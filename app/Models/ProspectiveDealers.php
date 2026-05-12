<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProspectiveDealers extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','status',
        'primary_contact_person_name','primary_phone','primary_fax','primary_email','primary_address','primary_city','primary_state','primary_country','primary_zip',

        'company_name','company_registered_office','company_business_office','company_date_incorporated','company_acn_abn','company_registered_office_nopobox','company_city','company_state','company_postcode','company_phone','company_fax','company_email',

        'marine_dealership','marine_dealership_position',

        'employer_row','position_row','period_row','city_row','reason_row',

        'business_interest',

        'year_row','franchise_row','new_row','market_row','used_row','parts_row','service_row','pf_row',

        'physical_facilities_locatons',

        'showroom_building','showroom_yard','used_building','used_yard','parts_building','parts_yard','service_building','service_yard','customer_building','customer_yard','employee_building','employee_yard','storage_building','storage_yard','general_building','general_yard','other_building','other_yard',

        'new_currentstaffing','new_proposedstaffing','new_namepersonnel','used_currentstaffing','used_proposedstaffing','used_namepersonnel','service_currentstaffing','service_proposedstaffing','service_namepersonnel','parts_currentstaffing','parts_proposedstaffing','parts_namepersonnel','admin_currentstaffing','admin_proposedstaffing','admin_namepersonnel','other_currentstaffing','other_proposedstaffing','other_namepersonnel','form_name',

        /*'bailment_surname_row','bailment_name_row','bailment_age_row','bailment_dob_row','bailment_drno_row','bailment_drexpiry_row','bailment_work_row','bailment_mobile_row','bailment_email_row','bailment_residence_row','bailment_dateappointed_row','bailment_share_row','bailment_ownership_row',*/
    ];
}
