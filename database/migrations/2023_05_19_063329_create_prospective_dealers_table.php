<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProspectiveDealersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prospective_dealers', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->unsigned();
            $table->string('status')->nullable();
            $table->string('primary_contact_person_name',100)->nullable();
            $table->string('primary_phone',15)->nullable();
            $table->string('primary_fax',15)->nullable();
            $table->string('primary_email',25)->nullable();
            $table->string('primary_address',200)->nullable();
            $table->string('primary_city',200)->nullable();
            $table->string('primary_state',200)->nullable();
            $table->string('primary_country',200)->nullable();
            $table->string('primary_zip',200)->nullable();

            $table->string('company_name',20)->nullable();
            $table->string('company_registered_office',200)->nullable();
            $table->string('company_business_office',200)->nullable();
            $table->date('company_date_incorporated')->nullable();
            $table->string('company_acn_abn',200)->nullable();
            $table->string('company_registered_office_nopobox',20)->nullable();
            $table->string('company_city',20)->nullable();
            $table->string('company_state',20)->nullable();
            $table->string('company_postcode',10)->nullable();
            $table->string('company_phone',15)->nullable();
            $table->string('company_fax',15)->nullable();
            $table->string('company_email',25)->nullable();

            $table->string('marine_dealership')->nullable();
            $table->string('marine_dealership_position')->nullable();

            $table->text('employer_row')->nullable();
            $table->text('position_row')->nullable();
            $table->text('period_row')->nullable();
            $table->text('city_row')->nullable();
            $table->text('reason_row')->nullable();

            $table->string('business_interest')->nullable();

            $table->text('year_row')->nullable();
            $table->text('franchise_row')->nullable();
            $table->text('new_row')->nullable();
            $table->text('market_row')->nullable();
            $table->text('used_row')->nullable();
            $table->text('parts_row')->nullable();
            $table->text('service_row')->nullable();
            $table->text('pf_row')->nullable();

            $table->string('physical_facilities_locatons')->nullable();

            $table->string('showroom_building')->nullable();
            $table->string('showroom_yard')->nullable();
            $table->string('used_building')->nullable();
            $table->string('used_yard')->nullable();
            $table->string('parts_building')->nullable();
            $table->string('parts_yard')->nullable();
            $table->string('service_building')->nullable();
            $table->string('service_yard')->nullable();
            $table->string('customer_building')->nullable();
            $table->string('customer_yard')->nullable();
            $table->string('employee_building')->nullable();
            $table->string('employee_yard')->nullable();
            $table->string('storage_building')->nullable();
            $table->string('storage_yard')->nullable();
            $table->string('general_building')->nullable();
            $table->string('general_yard')->nullable();
            $table->string('other_building')->nullable();
            $table->string('other_yard')->nullable();


            $table->string('new_currentstaffing')->nullable();
            $table->string('new_proposedstaffing')->nullable();
            $table->string('new_namepersonnel')->nullable();
            $table->string('used_currentstaffing')->nullable();
            $table->string('used_proposedstaffing')->nullable();
            $table->string('used_namepersonnel')->nullable();
            $table->string('service_currentstaffing')->nullable();
            $table->string('service_proposedstaffing')->nullable();
            $table->string('service_namepersonnel')->nullable();
            $table->string('parts_currentstaffing')->nullable();
            $table->string('parts_proposedstaffing')->nullable();
            $table->string('parts_namepersonnel')->nullable();
            $table->string('admin_currentstaffing')->nullable();
            $table->string('admin_proposedstaffing')->nullable();
            $table->string('admin_namepersonnel')->nullable();
            $table->string('other_currentstaffing')->nullable();
            $table->string('other_proposedstaffing')->nullable();
            $table->string('other_namepersonnel')->nullable();

           /* $table->text('bailment_surname_row')->nullable();
            $table->text('bailment_name_row')->nullable();
            $table->text('bailment_age_row')->nullable();
            $table->text('bailment_dob_row')->nullable();
            $table->text('bailment_drno_row')->nullable();
            $table->text('bailment_drexpiry_row')->nullable();
            $table->text('bailment_work_row')->nullable();
            $table->text('bailment_mobile_row')->nullable();
            $table->text('bailment_email_row')->nullable();
            $table->text('bailment_residence_row')->nullable();
            $table->text('bailment_dateappointed_row')->nullable();
            $table->text('bailment_share_row')->nullable();
            $table->text('bailment_ownership_row')->nullable();*/


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('prospective_dealers');
    }
}
