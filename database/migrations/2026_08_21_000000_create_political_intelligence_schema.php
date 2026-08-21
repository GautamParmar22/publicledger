<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // GP - 21-08-2026 code comment - Up migration for political intelligence database tables

        // 1. States table
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code', 10)->nullable()->unique();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
        });

        // 2. Constituencies table
        Schema::create('constituencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('state_id')->constrained('states')->onDelete('cascade');
            $table->string('name');
            $table->string('code')->nullable();
            $table->string('constituency_type'); // Lok Sabha, Legislative Assembly
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index(['state_id', 'constituency_type']);
        });

        // 3. Political Parties table
        Schema::create('political_parties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->string('abbreviation')->nullable();
            $table->string('election_commission_code')->nullable();
            $table->foreignId('state_id')->nullable()->constrained('states')->onDelete('set null');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('abbreviation');
        });

        // 4. People table
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('full_name');
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('person_type')->default('politician'); // politician, government_officer, public_official, other
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('status')->default('active');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('full_name');
            $table->index('person_type');
            $table->index('status');
        });

        // 5. Elections table
        Schema::create('elections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('election_type'); // Lok Sabha, State Assembly, Rajya Sabha, Local Body, Other
            $table->integer('year');
            $table->foreignId('state_id')->nullable()->constrained('states')->onDelete('set null');
            $table->date('poll_date')->nullable();
            $table->date('result_date')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index(['election_type', 'year']);
        });

        // 6. Sources table
        Schema::create('sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('source_type'); // myneta, election_commission, dopt, ips_portal, ifs_portal, other
            $table->string('base_url');
            $table->boolean('is_official')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('robots_checked_at')->nullable();
            $table->timestamp('terms_checked_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
        });

        // 7. Source Collections table
        Schema::create('source_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->constrained('sources')->onDelete('cascade');
            $table->string('name');
            $table->string('collection_type'); // index_page, api_endpoint, file_dump
            $table->string('index_url');
            $table->foreignId('election_id')->nullable()->constrained('elections')->onDelete('set null');
            $table->foreignId('state_id')->nullable()->constrained('states')->onDelete('set null');
            $table->string('status')->default('pending'); // pending, crawling, completed, failed
            $table->timestamp('last_crawled_at')->nullable();
            $table->timestamp('next_crawl_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index(['source_id', 'status']);
        });

        // 8. Source Documents table
        Schema::create('source_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->constrained('sources')->onDelete('cascade');
            $table->foreignId('source_collection_id')->nullable()->constrained('source_collections')->onDelete('set null');
            $table->text('url');
            $table->string('document_type'); // html, pdf, json, csv, api_response
            $table->string('external_id')->nullable(); // Unique ID from source
            $table->string('title')->nullable();
            $table->string('content_hash')->nullable();
            $table->string('storage_path')->nullable();
            $table->integer('http_status')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('fetched_at')->nullable();
            $table->string('parser_version')->nullable();
            $table->string('status')->default('pending'); // pending, fetched, parsed, failed
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index(['source_id', 'external_id']);
        });

        // 9. Source Snapshots table
        Schema::create('source_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_document_id')->constrained('source_documents')->onDelete('cascade');
            $table->string('content_type');
            $table->string('content_hash');
            $table->longText('raw_content')->nullable();
            $table->jsonb('normalized_payload')->nullable();
            $table->timestamp('fetched_at');
            $table->string('parser_version');
            $table->timestamps();
        });

        // 10. Declarations table
        Schema::create('declarations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            $table->foreignId('election_id')->nullable()->constrained('elections')->onDelete('set null');
            $table->foreignId('source_id')->constrained('sources')->onDelete('cascade');
            $table->foreignId('source_document_id')->nullable()->constrained('source_documents')->onDelete('set null');
            
            $table->string('declaration_type'); // election_affidavit, ias_ipr, ips_ipr, ifs_ipr
            $table->date('filing_date')->nullable();
            $table->string('financial_year')->nullable();

            $table->decimal('total_assets', 20, 2)->nullable();
            $table->decimal('movable_assets', 20, 2)->nullable();
            $table->decimal('immovable_assets', 20, 2)->nullable();
            $table->decimal('total_liabilities', 20, 2)->nullable();

            $table->decimal('declared_income', 20, 2)->nullable();
            $table->decimal('spouse_income', 20, 2)->nullable();
            $table->decimal('dependents_income', 20, 2)->nullable();

            $table->integer('criminal_cases_count')->nullable()->default(0);
            $table->string('education')->nullable();

            $table->jsonb('raw_payload')->nullable();
            $table->string('parser_version')->nullable();
            $table->timestamps();

            $table->index(['person_id', 'declaration_type']);
            $table->index('election_id');
        });

        // 11. Political Positions table
        Schema::create('political_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            $table->foreignId('party_id')->nullable()->constrained('political_parties')->onDelete('set null');
            $table->string('position'); // MLA, MP, Minister, Party President, Candidate, etc.
            $table->foreignId('state_id')->nullable()->constrained('states')->onDelete('set null');
            $table->foreignId('constituency_id')->nullable()->constrained('constituencies')->onDelete('set null');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->foreignId('source_document_id')->nullable()->constrained('source_documents')->onDelete('set null');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('person_id');
        });

        // 12. Assets table
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('declaration_id')->constrained('declarations')->onDelete('cascade');
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            
            $table->string('asset_type'); // movable, other
            $table->string('asset_category'); // cash, bank_deposit, insurance, pension, jewellery, vehicle, other_movable
            
            $table->text('description')->nullable();
            $table->decimal('quantity', 15, 4)->nullable();

            $table->decimal('declared_value', 20, 2)->nullable();
            $table->decimal('declared_cost', 20, 2)->nullable();

            $table->string('ownership_type')->nullable(); // self, spouse, dependent, huf, joint
            $table->string('holder_name')->nullable();

            $table->date('acquisition_date')->nullable();
            $table->string('acquisition_method')->nullable();

            $table->foreignId('source_document_id')->nullable()->constrained('source_documents')->onDelete('set null');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index(['declaration_id', 'asset_category']);
            $table->index('person_id');
        });

        // 13. Properties table
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('declaration_id')->constrained('declarations')->onDelete('cascade');
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');

            $table->string('property_type'); // agricultural_land, non_agricultural_land, residential, commercial, industrial, other_immovable
            $table->string('ownership_type')->nullable(); // self, spouse, dependent, huf, joint

            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->string('village')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->foreignId('state_id')->nullable()->constrained('states')->onDelete('set null');

            $table->decimal('area', 15, 4)->nullable();
            $table->string('area_unit')->nullable();

            $table->date('acquisition_date')->nullable();
            $table->string('acquisition_method')->nullable();

            $table->decimal('purchase_price', 20, 2)->nullable();
            $table->decimal('declared_value', 20, 2)->nullable();
            $table->decimal('annual_income', 20, 2)->nullable();

            $table->text('encumbrance')->nullable();

            $table->foreignId('source_document_id')->nullable()->constrained('source_documents')->onDelete('set null');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index(['declaration_id', 'property_type']);
            $table->index('person_id');
        });

        // 14. Securities / Companies table
        Schema::create('securities', function (Blueprint $table) {
            $table->id();
            $table->string('security_type'); // equity, mutual_fund, etf, bond, debenture, government_security, other
            $table->string('name');
            $table->string('symbol')->nullable();
            $table->string('isin')->nullable();
            $table->string('exchange')->nullable();
            $table->string('issuer_name')->nullable();
            $table->string('sector')->nullable();
            $table->string('industry')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('isin');
        });

        // 15. Security Holdings table
        Schema::create('security_holdings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('declaration_id')->constrained('declarations')->onDelete('cascade');
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            $table->foreignId('security_id')->constrained('securities')->onDelete('cascade');

            $table->decimal('quantity', 15, 4)->nullable();
            $table->decimal('declared_value', 20, 2)->nullable();
            $table->decimal('declared_cost', 20, 2)->nullable();

            $table->string('ownership_type')->nullable(); // self, spouse, dependent, huf, joint
            $table->string('holder_name')->nullable();

            $table->date('acquisition_date')->nullable();
            $table->foreignId('source_document_id')->nullable()->constrained('source_documents')->onDelete('set null');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index(['declaration_id', 'security_id']);
            $table->index('person_id');
        });

        // 16. Liabilities table
        Schema::create('liabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('declaration_id')->constrained('declarations')->onDelete('cascade');
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');

            $table->string('liability_type'); // bank_loan, institutional_loan, government_dues, other_liability
            $table->string('institution')->nullable();
            $table->text('description')->nullable();

            $table->decimal('principal_amount', 20, 2)->nullable();
            $table->decimal('outstanding_amount', 20, 2)->nullable();
            $table->decimal('interest_rate', 5, 2)->nullable();

            $table->foreignId('source_document_id')->nullable()->constrained('source_documents')->onDelete('set null');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('declaration_id');
            $table->index('person_id');
        });

        // 17. Income Records table
        Schema::create('income_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('declaration_id')->constrained('declarations')->onDelete('cascade');
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');

            $table->string('income_type'); // salary, business, agriculture, rent, interest, dividend, capital_gain, other
            $table->string('financial_year')->nullable();
            $table->decimal('amount', 20, 2);

            $table->foreignId('source_document_id')->nullable()->constrained('source_documents')->onDelete('set null');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index('declaration_id');
            $table->index('person_id');
        });

        // 18. Watchlist Items table (Workspace pivot)
        Schema::create('watchlist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->onDelete('cascade');
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['workspace_id', 'person_id']);
        });

        // 19. Data Changes table
        Schema::create('data_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            $table->foreignId('declaration_id')->nullable()->constrained('declarations')->onDelete('cascade');

            $table->string('entity_type'); // asset, property, security_holding, liability, income_record, political_position
            $table->unsignedBigInteger('entity_id');

            $table->string('change_type'); // asset_added, asset_removed, asset_value_changed, property_added, etc.

            $table->jsonb('old_value')->nullable();
            $table->jsonb('new_value')->nullable();
            
            $table->string('severity')->default('medium'); // low, medium, high, critical
            $table->timestamp('detected_at');
            $table->foreignId('source_document_id')->constrained('source_documents')->onDelete('cascade');
            
            $table->timestamps();

            $table->index('person_id');
            $table->index(['entity_type', 'entity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // GP - 21-08-2026 code comment - Down migration for political intelligence database tables

        Schema::dropIfExists('data_changes');
        Schema::dropIfExists('watchlist_items');
        Schema::dropIfExists('income_records');
        Schema::dropIfExists('liabilities');
        Schema::dropIfExists('security_holdings');
        Schema::dropIfExists('securities');
        Schema::dropIfExists('properties');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('political_positions');
        Schema::dropIfExists('declarations');
        Schema::dropIfExists('source_snapshots');
        Schema::dropIfExists('source_documents');
        Schema::dropIfExists('source_collections');
        Schema::dropIfExists('sources');
        Schema::dropIfExists('elections');
        Schema::dropIfExists('people');
        Schema::dropIfExists('political_parties');
        Schema::dropIfExists('constituencies');
        Schema::dropIfExists('states');
    }
};
