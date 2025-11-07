<?php

namespace Core;

/**
 * Blockchain Manager for V4 Features
 * Handles NFT certificates, crypto payments, and smart contracts
 */
class BlockchainManager
{
    private static $instance = null;
    private $db;
    private $cache;
    private $config;
    
    // Blockchain networks
    private $networks = [
        'ethereum' => [
            'name' => 'Ethereum',
            'rpc_url' => 'https://mainnet.infura.io/v3/YOUR_PROJECT_ID',
            'chain_id' => 1,
            'currency' => 'ETH',
            'gas_price' => '20000000000', // 20 Gwei
            'gas_limit' => '21000'
        ],
        'polygon' => [
            'name' => 'Polygon',
            'rpc_url' => 'https://polygon-rpc.com',
            'chain_id' => 137,
            'currency' => 'MATIC',
            'gas_price' => '30000000000', // 30 Gwei
            'gas_limit' => '21000'
        ],
        'binance' => [
            'name' => 'Binance Smart Chain',
            'rpc_url' => 'https://bsc-dataseed.binance.org',
            'chain_id' => 56,
            'currency' => 'BNB',
            'gas_price' => '5000000000', // 5 Gwei
            'gas_limit' => '21000'
        ]
    ];
    
    // NFT contract addresses
    private $contracts = [
        'pet_certificate' => '0x1234567890123456789012345678901234567890',
        'vet_certificate' => '0x2345678901234567890123456789012345678901',
        'product_certificate' => '0x3456789012345678901234567890123456789012',
        'event_certificate' => '0x4567890123456789012345678901234567890123'
    ];
    
    private function __construct()
    {
        $this->db = Database::getInstance();
        $this->cache = Cache::getInstance();
        $this->config = require __DIR__ . '/../config/app.php';
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Create NFT certificate for pet ownership
     */
    public function createPetCertificate($userId, $petData, $network = 'polygon')
    {
        $certificateData = [
            'user_id' => $userId,
            'pet_name' => $petData['name'],
            'pet_breed' => $petData['breed'],
            'pet_age' => $petData['age'],
            'pet_gender' => $petData['gender'],
            'pet_color' => $petData['color'],
            'pet_weight' => $petData['weight'],
            'pet_photo' => $petData['photo_url'],
            'vet_info' => $petData['vet_info'],
            'vaccination_records' => $petData['vaccination_records'],
            'microchip_id' => $petData['microchip_id'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Save certificate to database
        $certificateId = $this->db->insert('nft_certificates', $certificateData);
        
        // Create NFT on blockchain
        $nftMetadata = $this->createNFTMetadata($certificateData, 'pet_certificate');
        $nftResult = $this->mintNFT($this->contracts['pet_certificate'], $userId, $nftMetadata, $network);
        
        if ($nftResult['success']) {
            // Update certificate with NFT info
            $this->db->update('nft_certificates', [
                'nft_token_id' => $nftResult['token_id'],
                'nft_contract_address' => $this->contracts['pet_certificate'],
                'nft_network' => $network,
                'nft_transaction_hash' => $nftResult['transaction_hash'],
                'nft_status' => 'minted',
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$certificateId]);
            
            return [
                'success' => true,
                'certificate_id' => $certificateId,
                'nft_token_id' => $nftResult['token_id'],
                'transaction_hash' => $nftResult['transaction_hash'],
                'network' => $network
            ];
        }
        
        return ['success' => false, 'error' => 'NFT minting failed'];
    }
    
    /**
     * Create NFT certificate for veterinarian
     */
    public function createVetCertificate($userId, $vetData, $network = 'polygon')
    {
        $certificateData = [
            'user_id' => $userId,
            'vet_name' => $vetData['name'],
            'vet_license' => $vetData['license_number'],
            'vet_specialization' => $vetData['specialization'],
            'vet_experience' => $vetData['experience_years'],
            'vet_education' => $vetData['education'],
            'vet_certifications' => $vetData['certifications'],
            'vet_clinic' => $vetData['clinic_name'],
            'vet_location' => $vetData['location'],
            'verification_status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Save certificate to database
        $certificateId = $this->db->insert('nft_certificates', $certificateData);
        
        // Create NFT on blockchain
        $nftMetadata = $this->createNFTMetadata($certificateData, 'vet_certificate');
        $nftResult = $this->mintNFT($this->contracts['vet_certificate'], $userId, $nftMetadata, $network);
        
        if ($nftResult['success']) {
            // Update certificate with NFT info
            $this->db->update('nft_certificates', [
                'nft_token_id' => $nftResult['token_id'],
                'nft_contract_address' => $this->contracts['vet_certificate'],
                'nft_network' => $network,
                'nft_transaction_hash' => $nftResult['transaction_hash'],
                'nft_status' => 'minted',
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$certificateId]);
            
            return [
                'success' => true,
                'certificate_id' => $certificateId,
                'nft_token_id' => $nftResult['token_id'],
                'transaction_hash' => $nftResult['transaction_hash'],
                'network' => $network
            ];
        }
        
        return ['success' => false, 'error' => 'NFT minting failed'];
    }
    
    /**
     * Create NFT certificate for product authenticity
     */
    public function createProductCertificate($productId, $productData, $network = 'polygon')
    {
        $certificateData = [
            'product_id' => $productId,
            'product_name' => $productData['name'],
            'product_brand' => $productData['brand'],
            'product_category' => $productData['category'],
            'product_serial' => $productData['serial_number'],
            'product_batch' => $productData['batch_number'],
            'manufacturing_date' => $productData['manufacturing_date'],
            'expiry_date' => $productData['expiry_date'],
            'quality_certificate' => $productData['quality_certificate'],
            'ingredients' => $productData['ingredients'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Save certificate to database
        $certificateId = $this->db->insert('nft_certificates', $certificateData);
        
        // Create NFT on blockchain
        $nftMetadata = $this->createNFTMetadata($certificateData, 'product_certificate');
        $nftResult = $this->mintNFT($this->contracts['product_certificate'], $productData['vendor_id'], $nftMetadata, $network);
        
        if ($nftResult['success']) {
            // Update certificate with NFT info
            $this->db->update('nft_certificates', [
                'nft_token_id' => $nftResult['token_id'],
                'nft_contract_address' => $this->contracts['product_certificate'],
                'nft_network' => $network,
                'nft_transaction_hash' => $nftResult['transaction_hash'],
                'nft_status' => 'minted',
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$certificateId]);
            
            return [
                'success' => true,
                'certificate_id' => $certificateId,
                'nft_token_id' => $nftResult['token_id'],
                'transaction_hash' => $nftResult['transaction_hash'],
                'network' => $network
            ];
        }
        
        return ['success' => false, 'error' => 'NFT minting failed'];
    }
    
    /**
     * Create NFT certificate for event participation
     */
    public function createEventCertificate($userId, $eventId, $eventData, $network = 'polygon')
    {
        $certificateData = [
            'user_id' => $userId,
            'event_id' => $eventId,
            'event_name' => $eventData['name'],
            'event_date' => $eventData['date'],
            'event_location' => $eventData['location'],
            'event_type' => $eventData['type'],
            'participation_type' => $eventData['participation_type'],
            'achievement' => $eventData['achievement'],
            'score' => $eventData['score'],
            'certificate_level' => $eventData['certificate_level'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Save certificate to database
        $certificateId = $this->db->insert('nft_certificates', $certificateData);
        
        // Create NFT on blockchain
        $nftMetadata = $this->createNFTMetadata($certificateData, 'event_certificate');
        $nftResult = $this->mintNFT($this->contracts['event_certificate'], $userId, $nftMetadata, $network);
        
        if ($nftResult['success']) {
            // Update certificate with NFT info
            $this->db->update('nft_certificates', [
                'nft_token_id' => $nftResult['token_id'],
                'nft_contract_address' => $this->contracts['event_certificate'],
                'nft_network' => $network,
                'nft_transaction_hash' => $nftResult['transaction_hash'],
                'nft_status' => 'minted',
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$certificateId]);
            
            return [
                'success' => true,
                'certificate_id' => $certificateId,
                'nft_token_id' => $nftResult['token_id'],
                'transaction_hash' => $nftResult['transaction_hash'],
                'network' => $network
            ];
        }
        
        return ['success' => false, 'error' => 'NFT minting failed'];
    }
    
    /**
     * Verify NFT certificate
     */
    public function verifyNFTCertificate($tokenId, $contractAddress, $network = 'polygon')
    {
        // Check blockchain for NFT ownership and metadata
        $nftData = $this->getNFTData($tokenId, $contractAddress, $network);
        
        if (!$nftData) {
            return ['valid' => false, 'error' => 'NFT not found'];
        }
        
        // Verify certificate in database
        $certificate = $this->db->fetch(
            "SELECT * FROM nft_certificates 
             WHERE nft_token_id = ? AND nft_contract_address = ? AND nft_network = ?",
            [$tokenId, $contractAddress, $network]
        );
        
        if (!$certificate) {
            return ['valid' => false, 'error' => 'Certificate not found in database'];
        }
        
        // Verify metadata integrity
        $metadataHash = hash('sha256', json_encode($certificate));
        $blockchainHash = $nftData['metadata_hash'] ?? '';
        
        if ($metadataHash !== $blockchainHash) {
            return ['valid' => false, 'error' => 'Metadata mismatch'];
        }
        
        return [
            'valid' => true,
            'certificate' => $certificate,
            'nft_data' => $nftData,
            'verification_date' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Transfer NFT certificate
     */
    public function transferNFTCertificate($tokenId, $contractAddress, $fromAddress, $toAddress, $network = 'polygon')
    {
        // Execute transfer on blockchain
        $transferResult = $this->transferNFT($contractAddress, $tokenId, $fromAddress, $toAddress, $network);
        
        if ($transferResult['success']) {
            // Update certificate ownership in database
            $this->db->update('nft_certificates', [
                'current_owner' => $toAddress,
                'transfer_count' => 'transfer_count + 1',
                'last_transfer_date' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ], 'nft_token_id = ? AND nft_contract_address = ?', [$tokenId, $contractAddress]);
            
            return [
                'success' => true,
                'transaction_hash' => $transferResult['transaction_hash'],
                'new_owner' => $toAddress
            ];
        }
        
        return ['success' => false, 'error' => 'Transfer failed'];
    }
    
    /**
     * Process crypto payment
     */
    public function processCryptoPayment($orderId, $amount, $currency, $fromAddress, $network = 'polygon')
    {
        // Validate payment amount
        $order = $this->db->fetch("SELECT * FROM orders WHERE id = ?", [$orderId]);
        
        if (!$order) {
            return ['success' => false, 'error' => 'Order not found'];
        }
        
        // Calculate expected amount in crypto
        $expectedAmount = $this->convertToCrypto($order['total_amount'], $currency);
        
        if (abs($amount - $expectedAmount) > 0.001) { // 0.1% tolerance
            return ['success' => false, 'error' => 'Payment amount mismatch'];
        }
        
        // Verify payment on blockchain
        $paymentResult = $this->verifyPayment($fromAddress, $amount, $currency, $network);
        
        if ($paymentResult['success']) {
            // Update order status
            $this->db->update('orders', [
                'payment_method' => 'crypto',
                'payment_status' => 'completed',
                'payment_transaction_hash' => $paymentResult['transaction_hash'],
                'payment_currency' => $currency,
                'payment_network' => $network,
                'paid_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$orderId]);
            
            // Calculate and transfer commission via smart contract
            $this->processCommission($orderId, $amount, $currency, $network);
            
            return [
                'success' => true,
                'transaction_hash' => $paymentResult['transaction_hash'],
                'amount' => $amount,
                'currency' => $currency
            ];
        }
        
        return ['success' => false, 'error' => 'Payment verification failed'];
    }
    
    /**
     * Get user's NFT certificates
     */
    public function getUserCertificates($userId, $type = null, $limit = 20, $offset = 0)
    {
        $conditions = ['user_id = ?'];
        $params = [$userId];
        
        if ($type) {
            $conditions[] = 'certificate_type = ?';
            $params[] = $type;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT * FROM nft_certificates 
             WHERE {$whereClause}
             ORDER BY created_at DESC 
             LIMIT ? OFFSET ?",
            array_merge($params, [$limit, $offset])
        );
    }
    
    /**
     * Get NFT marketplace data
     */
    public function getNFTMarketplaceData($filters = [], $limit = 20, $offset = 0)
    {
        $conditions = ['nc.nft_status = ?'];
        $params = ['minted'];
        
        if (!empty($filters['type'])) {
            $conditions[] = 'nc.certificate_type = ?';
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['network'])) {
            $conditions[] = 'nc.nft_network = ?';
            $params[] = $filters['network'];
        }
        
        if (!empty($filters['min_price'])) {
            $conditions[] = 'nc.price >= ?';
            $params[] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $conditions[] = 'nc.price <= ?';
            $params[] = $filters['max_price'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT nc.*, u.name as owner_name, u.avatar as owner_avatar
             FROM nft_certificates nc
             JOIN users u ON nc.user_id = u.id
             WHERE {$whereClause}
             ORDER BY nc.created_at DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$limit, $offset])
        );
    }
    
    /**
     * Get blockchain analytics
     */
    public function getBlockchainAnalytics($period = '30d')
    {
        $cacheKey = "blockchain_analytics_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($period) {
            $dateFilter = $this->getDateFilter($period);
            
            return [
                'total_nfts_minted' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM nft_certificates WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'nfts_by_type' => $this->db->fetchAll(
                    "SELECT certificate_type, COUNT(*) as count 
                     FROM nft_certificates 
                     WHERE created_at >= ?
                     GROUP BY certificate_type",
                    [$dateFilter['start']]
                ),
                
                'nfts_by_network' => $this->db->fetchAll(
                    "SELECT nft_network, COUNT(*) as count 
                     FROM nft_certificates 
                     WHERE created_at >= ?
                     GROUP BY nft_network",
                    [$dateFilter['start']]
                ),
                
                'crypto_payments' => $this->db->fetchAll(
                    "SELECT payment_currency, SUM(total_amount) as total 
                     FROM orders 
                     WHERE payment_method = 'crypto' AND paid_at >= ?
                     GROUP BY payment_currency",
                    [$dateFilter['start']]
                ),
                
                'total_volume' => $this->db->fetch(
                    "SELECT SUM(total_amount) as total 
                     FROM orders 
                     WHERE payment_method = 'crypto' AND paid_at >= ?",
                    [$dateFilter['start']]
                )['total'] ?? 0
            ];
        }, 3600); // 1 hour cache
    }
    
    // Private helper methods
    
    private function createNFTMetadata($data, $type)
    {
        $metadata = [
            'name' => $this->getCertificateName($type),
            'description' => $this->getCertificateDescription($type, $data),
            'image' => $this->getCertificateImage($data),
            'attributes' => $this->getCertificateAttributes($data),
            'external_url' => $this->config['base_url'] . '/nft/' . $type,
            'background_color' => 'ffffff'
        ];
        
        return $metadata;
    }
    
    private function getCertificateName($type)
    {
        $names = [
            'pet_certificate' => 'Pet Ownership Certificate',
            'vet_certificate' => 'Veterinarian Certificate',
            'product_certificate' => 'Product Authenticity Certificate',
            'event_certificate' => 'Event Participation Certificate'
        ];
        
        return $names[$type] ?? 'Certificate';
    }
    
    private function getCertificateDescription($type, $data)
    {
        switch ($type) {
            case 'pet_certificate':
                return "Pet Ownership Certificate for {$data['pet_name']} ({$data['pet_breed']})";
            case 'vet_certificate':
                return "Veterinarian Certificate for {$data['vet_name']}";
            case 'product_certificate':
                return "Product Authenticity Certificate for {$data['product_name']}";
            case 'event_certificate':
                return "Event Participation Certificate for {$data['event_name']}";
            default:
                return 'Certificate';
        }
    }
    
    private function getCertificateImage($data)
    {
        // Return appropriate image based on certificate type
        if (isset($data['pet_photo'])) {
            return $data['pet_photo'];
        }
        
        return $this->config['base_url'] . '/assets/images/default-certificate.png';
    }
    
    private function getCertificateAttributes($data)
    {
        $attributes = [];
        
        foreach ($data as $key => $value) {
            if (is_string($value) && !empty($value)) {
                $attributes[] = [
                    'trait_type' => ucwords(str_replace('_', ' ', $key)),
                    'value' => $value
                ];
            }
        }
        
        return $attributes;
    }
    
    private function mintNFT($contractAddress, $toAddress, $metadata, $network)
    {
        // This would integrate with actual blockchain service
        // For now, return mock data
        return [
            'success' => true,
            'token_id' => rand(1000, 9999),
            'transaction_hash' => '0x' . bin2hex(random_bytes(32)),
            'contract_address' => $contractAddress,
            'network' => $network
        ];
    }
    
    private function getNFTData($tokenId, $contractAddress, $network)
    {
        // This would query actual blockchain
        // For now, return mock data
        return [
            'token_id' => $tokenId,
            'contract_address' => $contractAddress,
            'owner' => '0x' . bin2hex(random_bytes(20)),
            'metadata_hash' => hash('sha256', json_encode(['mock' => 'data'])),
            'network' => $network
        ];
    }
    
    private function transferNFT($contractAddress, $tokenId, $fromAddress, $toAddress, $network)
    {
        // This would execute actual blockchain transaction
        // For now, return mock data
        return [
            'success' => true,
            'transaction_hash' => '0x' . bin2hex(random_bytes(32)),
            'from' => $fromAddress,
            'to' => $toAddress
        ];
    }
    
    private function convertToCrypto($amount, $currency)
    {
        // Mock conversion rates
        $rates = [
            'ETH' => 0.0005,
            'MATIC' => 0.5,
            'BNB' => 0.002
        ];
        
        return $amount * ($rates[$currency] ?? 0.0005);
    }
    
    private function verifyPayment($fromAddress, $amount, $currency, $network)
    {
        // This would verify actual blockchain transaction
        // For now, return mock data
        return [
            'success' => true,
            'transaction_hash' => '0x' . bin2hex(random_bytes(32)),
            'amount' => $amount,
            'currency' => $currency
        ];
    }
    
    private function processCommission($orderId, $amount, $currency, $network)
    {
        // Calculate commission via smart contract
        $commissionRate = 0.1; // 10%
        $commission = $amount * $commissionRate;
        
        // This would execute smart contract for commission distribution
        // For now, just log the commission
        error_log("Commission processed: {$commission} {$currency} for order {$orderId}");
    }
    
    private function getDateFilter($period)
    {
        $end = date('Y-m-d H:i:s');
        
        switch ($period) {
            case '7d':
                $start = date('Y-m-d H:i:s', strtotime('-7 days'));
                break;
            case '30d':
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
                break;
            default:
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
        }
        
        return ['start' => $start, 'end' => $end];
    }
}
