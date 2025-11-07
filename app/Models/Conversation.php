<?php

namespace App\Models;

class Conversation extends Model
{
    protected $table = 'conversations';
    protected $fillable = [
        'type', 'subject', 'status', 'last_message_at', 'created_at', 'updated_at'
    ];

    public function participants()
    {
        return ConversationParticipant::where('conversation_id', '=', $this->id);
    }

    public function messages()
    {
        return Message::where('conversation_id', '=', $this->id);
    }

    public function lastMessage()
    {
        return Message::first('conversation_id', '=', $this->id)
                      ->orderBy('created_at', 'DESC');
    }

    public function unreadMessagesCount($userId)
    {
        $instance = new Message();
        $result = $instance->db->fetch(
            "SELECT COUNT(*) as count FROM messages 
             WHERE conversation_id = ? AND sender_id != ? AND is_read = 0",
            [$this->id, $userId]
        );

        return $result ? $result['count'] : 0;
    }

    public function isOpen()
    {
        return $this->status === 'open';
    }

    public function isClosed()
    {
        return $this->status === 'closed';
    }

    public function isArchived()
    {
        return $this->status === 'archived';
    }

    public function getStatusName()
    {
        $statuses = [
            'open' => 'Açık',
            'closed' => 'Kapalı',
            'archived' => 'Arşivlendi'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getTypeName()
    {
        $types = [
            'product_inquiry' => 'Ürün Sorgusu',
            'vendor_support' => 'Satıcı Desteği',
            'vet_consultation' => 'Veteriner Konsültasyonu',
            'general' => 'Genel'
        ];

        return $types[$this->type] ?? $this->type;
    }

    public function addParticipant($userId, $role)
    {
        $participant = new ConversationParticipant([
            'conversation_id' => $this->id,
            'user_id' => $userId,
            'role' => $role
        ]);

        return $participant->save();
    }

    public function removeParticipant($userId)
    {
        $participant = ConversationParticipant::first('conversation_id', '=', $this->id)
                                            ->where('user_id', '=', $userId);
        
        return $participant ? $participant->delete() : false;
    }

    public function hasParticipant($userId)
    {
        $participant = ConversationParticipant::first('conversation_id', '=', $this->id)
                                            ->where('user_id', '=', $userId);
        
        return $participant !== null;
    }

    public function getParticipant($userId)
    {
        return ConversationParticipant::first('conversation_id', '=', $this->id)
                                    ->where('user_id', '=', $userId);
    }

    public function getOtherParticipants($userId)
    {
        return ConversationParticipant::where('conversation_id', '=', $this->id)
                                    ->where('user_id', '!=', $userId);
    }

    public function close()
    {
        $this->status = 'closed';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function archive()
    {
        $this->status = 'archived';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function reopen()
    {
        $this->status = 'open';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function updateLastMessageTime()
    {
        $this->last_message_at = date('Y-m-d H:i:s');
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsRead($userId)
    {
        $participant = $this->getParticipant($userId);
        if ($participant) {
            $participant->last_read_at = date('Y-m-d H:i:s');
            $participant->save();

            // Mark messages as read
            $this->db->update(
                'messages',
                ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')],
                'conversation_id = ? AND sender_id != ?',
                [$this->id, $userId]
            );
        }
    }

    public static function createForProductInquiry($productId, $customerId, $subject = null)
    {
        $product = Product::find($productId);
        if (!$product) {
            return false;
        }

        $conversation = new static([
            'type' => 'product_inquiry',
            'subject' => $subject ?: $product->title . ' hakkında soru',
            'status' => 'open'
        ]);

        if ($conversation->save()) {
            // Add customer
            $conversation->addParticipant($customerId, 'customer');
            
            // Add vendor
            $conversation->addParticipant($product->vendor()->user_id, 'vendor');
            
            return $conversation;
        }

        return false;
    }

    public static function createForVetConsultation($vetId, $customerId, $subject = null)
    {
        $vet = Vet::find($vetId);
        if (!$vet) {
            return false;
        }

        $conversation = new static([
            'type' => 'vet_consultation',
            'subject' => $subject ?: $vet->clinic_name . ' konsültasyonu',
            'status' => 'open'
        ]);

        if ($conversation->save()) {
            // Add customer
            $conversation->addParticipant($customerId, 'customer');
            
            // Add vet
            $conversation->addParticipant($vet->user_id, 'vet');
            
            return $conversation;
        }

        return false;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['status_name'] = $this->getStatusName();
        $array['type_name'] = $this->getTypeName();
        return $array;
    }
}
