<?php

namespace App\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\ConversationParticipant;
use App\Models\Product;
use App\Models\Vet;
use App\Models\Notification;

class MessagingController extends Controller
{
    public function index()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $conversations = ConversationParticipant::getConversationsForUser($this->user->id);
        
        $data = [
            'conversations' => $conversations,
            'unread_count' => Message::getUnreadCountForUser($this->user->id)
        ];

        $this->render('messaging.index', $data);
    }

    public function show($conversationId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $conversation = Conversation::find($conversationId);
        if (!$conversation || !$conversation->hasParticipant($this->user->id)) {
            $this->render('errors.404');
            return;
        }

        // Mark conversation as read
        $conversation->markAsRead($this->user->id);

        $messages = Message::getMessagesForConversation($conversationId);
        $participants = ConversationParticipant::getActiveParticipants($conversationId);

        $data = [
            'conversation' => $conversation,
            'messages' => array_reverse($messages), // Reverse to show oldest first
            'participants' => $participants
        ];

        $this->render('messaging.show', $data);
    }

    public function store()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'conversation_id' => 'required|integer',
            'content' => 'required|min:1|max:2000'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $conversation = Conversation::find($data['conversation_id']);
        if (!$conversation || !$conversation->hasParticipant($this->user->id)) {
            $this->json(['success' => false, 'message' => 'Konuşma bulunamadı.'], 404);
            return;
        }

        if ($conversation->isClosed()) {
            $this->json(['success' => false, 'message' => 'Bu konuşma kapalı.'], 400);
            return;
        }

        $message = new Message([
            'conversation_id' => $data['conversation_id'],
            'sender_id' => $this->user->id,
            'message_type' => 'text',
            'content' => $data['content']
        ]);

        if ($message->save()) {
            // Update conversation's last message time
            $conversation->updateLastMessageTime();

            // Send notifications to other participants
            $this->notifyOtherParticipants($conversation, $message);

            $this->json([
                'success' => true,
                'message' => 'Mesaj gönderildi.',
                'message_id' => $message->id
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Mesaj gönderilemedi.'], 500);
        }
    }

    public function uploadAttachment()
    {
        if (!$this->requireAuth()) {
            return;
        }

        if (!isset($_FILES['attachment']) || $_FILES['attachment']['error'] !== UPLOAD_ERR_OK) {
            $this->json(['success' => false, 'message' => 'Dosya yüklenemedi.'], 400);
            return;
        }

        $data = $_POST;
        $rules = [
            'conversation_id' => 'required|integer',
            'content' => 'max:500'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $conversation = Conversation::find($data['conversation_id']);
        if (!$conversation || !$conversation->hasParticipant($this->user->id)) {
            $this->json(['success' => false, 'message' => 'Konuşma bulunamadı.'], 404);
            return;
        }

        if ($conversation->isClosed()) {
            $this->json(['success' => false, 'message' => 'Bu konuşma kapalı.'], 400);
            return;
        }

        $message = new Message([
            'conversation_id' => $data['conversation_id'],
            'sender_id' => $this->user->id,
            'content' => $data['content'] ?? ''
        ]);

        // Validate attachment
        $validation = $message->validateAttachment($_FILES['attachment']);
        if (!$validation['success']) {
            $this->json(['success' => false, 'message' => $validation['error']], 400);
            return;
        }

        // Save attachment
        $uploadResult = $message->saveAttachment($_FILES['attachment']);
        if (!$uploadResult['success']) {
            $this->json(['success' => false, 'message' => $uploadResult['error']], 400);
            return;
        }

        if ($message->save()) {
            // Update conversation's last message time
            $conversation->updateLastMessageTime();

            // Send notifications to other participants
            $this->notifyOtherParticipants($conversation, $message);

            $this->json([
                'success' => true,
                'message' => 'Dosya gönderildi.',
                'message_id' => $message->id,
                'attachment_url' => $message->getAttachmentUrl()
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Mesaj gönderilemedi.'], 500);
        }
    }

    public function startProductInquiry()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'product_id' => 'required|integer',
            'subject' => 'max:200',
            'message' => 'required|min:10|max:1000'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $product = Product::find($data['product_id']);
        if (!$product || !$product->isActive()) {
            $this->json(['success' => false, 'message' => 'Ürün bulunamadı.'], 404);
            return;
        }

        // Check if conversation already exists
        $existingConversation = $this->findExistingProductInquiry($product->id, $this->user->id);
        if ($existingConversation) {
            $this->json([
                'success' => false, 
                'message' => 'Bu ürün için zaten bir konuşmanız var.',
                'conversation_id' => $existingConversation->id
            ], 400);
            return;
        }

        // Create conversation
        $conversation = Conversation::createForProductInquiry($product->id, $this->user->id, $data['subject']);

        if ($conversation) {
            // Send initial message
            $message = new Message([
                'conversation_id' => $conversation->id,
                'sender_id' => $this->user->id,
                'message_type' => 'text',
                'content' => $data['message']
            ]);

            if ($message->save()) {
                $conversation->updateLastMessageTime();

                // Notify vendor
                Notification::createForUser(
                    $product->vendor()->user_id,
                    'new_product_inquiry',
                    'Yeni Ürün Sorgusu',
                    $this->user->name . ' ' . $product->title . ' hakkında soru sordu.',
                    [
                        'conversation_id' => $conversation->id,
                        'product_id' => $product->id,
                        'customer_name' => $this->user->name
                    ]
                );

                $this->json([
                    'success' => true,
                    'message' => 'Sorgu gönderildi.',
                    'conversation_id' => $conversation->id
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Mesaj gönderilemedi.'], 500);
            }
        } else {
            $this->json(['success' => false, 'message' => 'Konuşma oluşturulamadı.'], 500);
        }
    }

    public function startVetConsultation()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'vet_id' => 'required|integer',
            'subject' => 'required|min:5|max:200',
            'message' => 'required|min:10|max:1000'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $vet = Vet::find($data['vet_id']);
        if (!$vet || !$vet->isActive()) {
            $this->json(['success' => false, 'message' => 'Veteriner bulunamadı.'], 404);
            return;
        }

        // Check if conversation already exists
        $existingConversation = $this->findExistingVetConsultation($vet->id, $this->user->id);
        if ($existingConversation) {
            $this->json([
                'success' => false, 
                'message' => 'Bu veteriner ile zaten bir konuşmanız var.',
                'conversation_id' => $existingConversation->id
            ], 400);
            return;
        }

        // Create conversation
        $conversation = Conversation::createForVetConsultation($vet->id, $this->user->id, $data['subject']);

        if ($conversation) {
            // Send initial message
            $message = new Message([
                'conversation_id' => $conversation->id,
                'sender_id' => $this->user->id,
                'message_type' => 'text',
                'content' => $data['message']
            ]);

            if ($message->save()) {
                $conversation->updateLastMessageTime();

                // Notify vet
                Notification::createForUser(
                    $vet->user_id,
                    'new_vet_consultation',
                    'Yeni Veteriner Konsültasyonu',
                    $this->user->name . ' sizinle konsültasyon başlattı.',
                    [
                        'conversation_id' => $conversation->id,
                        'vet_id' => $vet->id,
                        'customer_name' => $this->user->name
                    ]
                );

                $this->json([
                    'success' => true,
                    'message' => 'Konsültasyon başlatıldı.',
                    'conversation_id' => $conversation->id
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Mesaj gönderilemedi.'], 500);
            }
        } else {
            $this->json(['success' => false, 'message' => 'Konuşma oluşturulamadı.'], 500);
        }
    }

    public function markAsRead($conversationId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $conversation = Conversation::find($conversationId);
        if (!$conversation || !$conversation->hasParticipant($this->user->id)) {
            $this->json(['success' => false, 'message' => 'Konuşma bulunamadı.'], 404);
            return;
        }

        $conversation->markAsRead($this->user->id);

        $this->json(['success' => true, 'message' => 'Konuşma okundu olarak işaretlendi.']);
    }

    public function closeConversation($conversationId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $conversation = Conversation::find($conversationId);
        if (!$conversation || !$conversation->hasParticipant($this->user->id)) {
            $this->json(['success' => false, 'message' => 'Konuşma bulunamadı.'], 404);
            return;
        }

        if ($conversation->close()) {
            // Send system message
            $message = new Message([
                'conversation_id' => $conversationId,
                'sender_id' => $this->user->id,
                'message_type' => 'system',
                'content' => $this->user->name . ' konuşmayı kapattı.'
            ]);
            $message->save();

            $this->json(['success' => true, 'message' => 'Konuşma kapatıldı.']);
        } else {
            $this->json(['success' => false, 'message' => 'Konuşma kapatılamadı.'], 500);
        }
    }

    public function getUnreadCount()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $count = Message::getUnreadCountForUser($this->user->id);

        $this->json([
            'success' => true,
            'unread_count' => $count
        ]);
    }

    public function getRecentMessages()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $limit = (int)($_GET['limit'] ?? 10);
        $messages = Message::getUnreadMessagesForUser($this->user->id);

        $this->json([
            'success' => true,
            'data' => array_slice($messages, 0, $limit)
        ]);
    }

    private function findExistingProductInquiry($productId, $userId)
    {
        $instance = new Conversation();
        $result = $instance->db->fetch(
            "SELECT c.* FROM conversations c
             JOIN conversation_participants cp ON c.id = cp.conversation_id
             WHERE c.type = 'product_inquiry' AND cp.user_id = ? AND c.status = 'open'
             AND EXISTS (
                 SELECT 1 FROM conversations c2
                 JOIN products p ON p.vendor_id = (
                     SELECT cp2.user_id FROM conversation_participants cp2
                     WHERE cp2.conversation_id = c.id AND cp2.role = 'vendor'
                 )
                 WHERE p.id = ?
             )",
            [$userId, $productId]
        );

        return $result ? new Conversation($result) : null;
    }

    private function findExistingVetConsultation($vetId, $userId)
    {
        $instance = new Conversation();
        $result = $instance->db->fetch(
            "SELECT c.* FROM conversations c
             JOIN conversation_participants cp ON c.id = cp.conversation_id
             WHERE c.type = 'vet_consultation' AND cp.user_id = ? AND c.status = 'open'
             AND EXISTS (
                 SELECT 1 FROM conversation_participants cp2
                 WHERE cp2.conversation_id = c.id AND cp2.role = 'vet'
                 AND cp2.user_id = (SELECT user_id FROM vets WHERE id = ?)
             )",
            [$userId, $vetId]
        );

        return $result ? new Conversation($result) : null;
    }

    private function notifyOtherParticipants($conversation, $message)
    {
        $otherParticipants = $conversation->getOtherParticipants($this->user->id);

        foreach ($otherParticipants as $participant) {
            Notification::createForUser(
                $participant->user_id,
                'new_message',
                'Yeni Mesaj',
                $this->user->name . ' size mesaj gönderdi.',
                [
                    'conversation_id' => $conversation->id,
                    'message_id' => $message->id,
                    'sender_name' => $this->user->name,
                    'message_preview' => $message->getShortContent(50)
                ]
            );
        }
    }

    private function getValidationErrors()
    {
        return $_SESSION['errors'] ?? [];
    }
}
