<?php

namespace App\Controllers;

use Core\BlockchainManager;
use Core\Auth;
use Core\View;
use Core\CSRF;

class BlockchainController extends Controller
{
    private $blockchainManager;

    public function __construct()
    {
        parent::__construct();
        $this->blockchainManager = BlockchainManager::getInstance();
    }

    /**
     * NFT certificates page
     */
    public function nft()
    {
        $user = Auth::user();
        $nfts = [];
        
        if ($user) {
            $nfts = $this->blockchainManager->getUserNfts($user->id);
        }

        View::render('blockchain/nft', [
            'title' => 'NFT Sertifikaları',
            'user' => $user,
            'nfts' => $nfts,
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Blockchain ve NFT entegrasyonu'
        ]);
    }

    /**
     * Crypto payments page
     */
    public function cryptoPayments()
    {
        View::render('blockchain/crypto-payments', [
            'title' => 'Kripto Ödemeler',
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Kripto para ödeme sistemi'
        ]);
    }

    /**
     * Mint NFT
     */
    public function mintNft()
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        CSRF::verifyToken();

        $petName = $_POST['pet_name'] ?? '';
        $petType = $_POST['pet_type'] ?? '';
        $petBreed = $_POST['pet_breed'] ?? '';
        $imageUrl = $_POST['image_url'] ?? '';

        if (empty($petName) || empty($petType)) {
            $this->json(['error' => 'Pet name and type are required'], 400);
            return;
        }

        try {
            $nftId = $this->blockchainManager->mintPetCertificate(
                Auth::user()->id,
                $petName,
                $petType,
                $petBreed,
                $imageUrl
            );

            $this->json([
                'success' => true,
                'nft_id' => $nftId,
                'message' => 'NFT certificate minted successfully'
            ]);
        } catch (\Exception $e) {
            $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get user NFTs
     */
    public function getUserNfts()
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        $nfts = $this->blockchainManager->getUserNfts(Auth::user()->id);
        $this->json(['success' => true, 'nfts' => $nfts]);
    }

    /**
     * Get NFT details
     */
    public function getNftDetails($id)
    {
        $nft = $this->blockchainManager->getNftById($id);
        
        if (!$nft) {
            $this->json(['error' => 'NFT not found'], 404);
            return;
        }

        $this->json(['success' => true, 'nft' => $nft]);
    }

    /**
     * Transfer NFT
     */
    public function transferNft()
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        CSRF::verifyToken();

        $nftId = $_POST['nft_id'] ?? '';
        $toAddress = $_POST['to_address'] ?? '';

        if (empty($nftId) || empty($toAddress)) {
            $this->json(['error' => 'NFT ID and recipient address are required'], 400);
            return;
        }

        try {
            $transactionId = $this->blockchainManager->transferNft(
                $nftId,
                Auth::user()->id,
                $toAddress
            );

            $this->json([
                'success' => true,
                'transaction_id' => $transactionId,
                'message' => 'NFT transferred successfully'
            ]);
        } catch (\Exception $e) {
            $this->json(['error' => $e->getMessage()], 500);
        }
    }
}
