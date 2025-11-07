-- NFT and Blockchain tables for V4

-- NFT Certificates table
CREATE TABLE IF NOT EXISTS nft_certificates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    product_id INTEGER,
    event_id INTEGER,
    certificate_type VARCHAR(50) NOT NULL, -- 'pet_certificate', 'vet_certificate', 'product_certificate', 'event_certificate'
    
    -- NFT Information
    nft_token_id VARCHAR(100),
    nft_contract_address VARCHAR(100),
    nft_network VARCHAR(20) DEFAULT 'polygon', -- 'ethereum', 'polygon', 'binance'
    nft_transaction_hash VARCHAR(100),
    nft_status VARCHAR(20) DEFAULT 'pending', -- 'pending', 'minted', 'transferred', 'burned'
    nft_metadata_url TEXT,
    
    -- Ownership Information
    current_owner VARCHAR(100),
    transfer_count INTEGER DEFAULT 0,
    last_transfer_date DATETIME,
    
    -- Certificate Data (JSON fields for flexibility)
    pet_data TEXT, -- JSON for pet certificates
    vet_data TEXT, -- JSON for vet certificates
    product_data TEXT, -- JSON for product certificates
    event_data TEXT, -- JSON for event certificates
    
    -- Marketplace Information
    is_listed INTEGER DEFAULT 0,
    price DECIMAL(18,8),
    price_currency VARCHAR(10) DEFAULT 'ETH',
    listing_expires_at DATETIME,
    
    -- Verification
    verification_status VARCHAR(20) DEFAULT 'pending', -- 'pending', 'verified', 'rejected'
    verified_by INTEGER,
    verified_at DATETIME,
    verification_notes TEXT,
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    FOREIGN KEY (event_id) REFERENCES pet_events(id) ON DELETE SET NULL,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL
);

-- NFT Transactions table
CREATE TABLE IF NOT EXISTS nft_transactions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    certificate_id INTEGER NOT NULL,
    transaction_type VARCHAR(20) NOT NULL, -- 'mint', 'transfer', 'burn', 'list', 'unlist'
    from_address VARCHAR(100),
    to_address VARCHAR(100),
    transaction_hash VARCHAR(100) NOT NULL,
    block_number INTEGER,
    gas_used INTEGER,
    gas_price DECIMAL(18,0),
    network VARCHAR(20) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending', -- 'pending', 'confirmed', 'failed'
    confirmed_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (certificate_id) REFERENCES nft_certificates(id) ON DELETE CASCADE
);

-- Crypto Payments table
CREATE TABLE IF NOT EXISTS crypto_payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    payment_method VARCHAR(20) NOT NULL, -- 'crypto'
    currency VARCHAR(10) NOT NULL, -- 'ETH', 'MATIC', 'BNB', etc.
    amount DECIMAL(18,8) NOT NULL,
    amount_fiat DECIMAL(10,2) NOT NULL,
    exchange_rate DECIMAL(18,8) NOT NULL,
    from_address VARCHAR(100) NOT NULL,
    to_address VARCHAR(100) NOT NULL,
    transaction_hash VARCHAR(100) NOT NULL,
    block_number INTEGER,
    network VARCHAR(20) NOT NULL,
    gas_used INTEGER,
    gas_price DECIMAL(18,0),
    status VARCHAR(20) DEFAULT 'pending', -- 'pending', 'confirmed', 'failed'
    confirmed_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Smart Contracts table
CREATE TABLE IF NOT EXISTS smart_contracts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    contract_address VARCHAR(100) NOT NULL,
    network VARCHAR(20) NOT NULL,
    contract_type VARCHAR(50) NOT NULL, -- 'nft', 'payment', 'governance', 'staking'
    abi TEXT, -- JSON ABI
    bytecode TEXT,
    is_verified INTEGER DEFAULT 0,
    verification_url VARCHAR(500),
    deployed_by VARCHAR(100),
    deployed_at DATETIME,
    is_active INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- DAO Proposals table
CREATE TABLE IF NOT EXISTS dao_proposals (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    proposal_type VARCHAR(50) NOT NULL, -- 'governance', 'treasury', 'feature', 'parameter'
    proposer_address VARCHAR(100) NOT NULL,
    proposer_voting_power DECIMAL(18,8) DEFAULT 0,
    start_block INTEGER NOT NULL,
    end_block INTEGER NOT NULL,
    voting_threshold DECIMAL(5,2) DEFAULT 50.00,
    quorum_threshold DECIMAL(5,2) DEFAULT 25.00,
    status VARCHAR(20) DEFAULT 'active', -- 'active', 'passed', 'rejected', 'executed'
    votes_for DECIMAL(18,8) DEFAULT 0,
    votes_against DECIMAL(18,8) DEFAULT 0,
    total_votes DECIMAL(18,8) DEFAULT 0,
    execution_tx_hash VARCHAR(100),
    executed_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- DAO Votes table
CREATE TABLE IF NOT EXISTS dao_votes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    proposal_id INTEGER NOT NULL,
    voter_address VARCHAR(100) NOT NULL,
    vote_choice VARCHAR(10) NOT NULL, -- 'for', 'against', 'abstain'
    voting_power DECIMAL(18,8) NOT NULL,
    transaction_hash VARCHAR(100) NOT NULL,
    block_number INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (proposal_id) REFERENCES dao_proposals(id) ON DELETE CASCADE,
    UNIQUE(proposal_id, voter_address)
);

-- Staking Pools table
CREATE TABLE IF NOT EXISTS staking_pools (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    token_address VARCHAR(100) NOT NULL,
    reward_token_address VARCHAR(100),
    pool_type VARCHAR(50) NOT NULL, -- 'liquidity', 'validator', 'governance'
    apy DECIMAL(5,2) DEFAULT 0.00,
    min_stake_amount DECIMAL(18,8) DEFAULT 0,
    max_stake_amount DECIMAL(18,8),
    lock_period_days INTEGER DEFAULT 0,
    total_staked DECIMAL(18,8) DEFAULT 0,
    total_rewards DECIMAL(18,8) DEFAULT 0,
    is_active INTEGER DEFAULT 1,
    network VARCHAR(20) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- User Stakes table
CREATE TABLE IF NOT EXISTS user_stakes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    pool_id INTEGER NOT NULL,
    stake_amount DECIMAL(18,8) NOT NULL,
    reward_amount DECIMAL(18,8) DEFAULT 0,
    stake_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    unlock_date DATETIME,
    is_unlocked INTEGER DEFAULT 0,
    transaction_hash VARCHAR(100),
    network VARCHAR(20) NOT NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (pool_id) REFERENCES staking_pools(id) ON DELETE CASCADE
);

-- Blockchain Networks table
CREATE TABLE IF NOT EXISTS blockchain_networks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(50) NOT NULL,
    chain_id INTEGER NOT NULL,
    rpc_url VARCHAR(500) NOT NULL,
    currency VARCHAR(10) NOT NULL,
    gas_price DECIMAL(18,0) DEFAULT 0,
    gas_limit INTEGER DEFAULT 21000,
    is_active INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(chain_id)
);

-- NFT Collections table
CREATE TABLE IF NOT EXISTS nft_collections (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    symbol VARCHAR(20) NOT NULL,
    description TEXT,
    image_url VARCHAR(500),
    contract_address VARCHAR(100) NOT NULL,
    network VARCHAR(20) NOT NULL,
    total_supply INTEGER DEFAULT 0,
    current_supply INTEGER DEFAULT 0,
    creator_address VARCHAR(100) NOT NULL,
    royalty_percentage DECIMAL(5,2) DEFAULT 0.00,
    is_verified INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_nft_certificates_user_id ON nft_certificates(user_id);
CREATE INDEX IF NOT EXISTS idx_nft_certificates_type ON nft_certificates(certificate_type);
CREATE INDEX IF NOT EXISTS idx_nft_certificates_network ON nft_certificates(nft_network);
CREATE INDEX IF NOT EXISTS idx_nft_certificates_status ON nft_certificates(nft_status);
CREATE INDEX IF NOT EXISTS idx_nft_certificates_token_id ON nft_certificates(nft_token_id);
CREATE INDEX IF NOT EXISTS idx_nft_certificates_contract ON nft_certificates(nft_contract_address);
CREATE INDEX IF NOT EXISTS idx_nft_transactions_certificate_id ON nft_transactions(certificate_id);
CREATE INDEX IF NOT EXISTS idx_nft_transactions_hash ON nft_transactions(transaction_hash);
CREATE INDEX IF NOT EXISTS idx_nft_transactions_network ON nft_transactions(network);
CREATE INDEX IF NOT EXISTS idx_crypto_payments_order_id ON crypto_payments(order_id);
CREATE INDEX IF NOT EXISTS idx_crypto_payments_user_id ON crypto_payments(user_id);
CREATE INDEX IF NOT EXISTS idx_crypto_payments_hash ON crypto_payments(transaction_hash);
CREATE INDEX IF NOT EXISTS idx_crypto_payments_network ON crypto_payments(network);
CREATE INDEX IF NOT EXISTS idx_smart_contracts_address ON smart_contracts(contract_address);
CREATE INDEX IF NOT EXISTS idx_smart_contracts_network ON smart_contracts(network);
CREATE INDEX IF NOT EXISTS idx_dao_proposals_status ON dao_proposals(status);
CREATE INDEX IF NOT EXISTS idx_dao_votes_proposal_id ON dao_votes(proposal_id);
CREATE INDEX IF NOT EXISTS idx_dao_votes_voter ON dao_votes(voter_address);
CREATE INDEX IF NOT EXISTS idx_staking_pools_token ON staking_pools(token_address);
CREATE INDEX IF NOT EXISTS idx_user_stakes_user_id ON user_stakes(user_id);
CREATE INDEX IF NOT EXISTS idx_user_stakes_pool_id ON user_stakes(pool_id);
CREATE INDEX IF NOT EXISTS idx_blockchain_networks_chain_id ON blockchain_networks(chain_id);
CREATE INDEX IF NOT EXISTS idx_nft_collections_contract ON nft_collections(contract_address);
CREATE INDEX IF NOT EXISTS idx_nft_collections_network ON nft_collections(network);
