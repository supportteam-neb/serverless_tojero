<?php

namespace Modules\BoatModule\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;
use App\Quotation;

class BoatModels extends Model
{

    use HasFactory;

    protected $fillable = ['boat_id', 'year_id', 'name', 'retail_price', 'dealer_price'];

    protected static function newFactory()
    {
        return \Modules\BoatModule\Database\factories\BoatModelsFactory::new();
    }


    public static function InserModelOptions($data, $modelId, $boatNo, $xlskeys)
    {

        $ordering = 0;
        for ($i = 0; $i < count($data); $i++) {

            $firstelement = current($data[ $i ]);
            array_shift($data[ $i ]);

            $specifications = $data[ $i ];
            $firstelement = "Manufacturer Options for " . $firstelement;
            $ordering = $i + 1;
            $values = array(
                'model_id'   => $modelId,
                'name'       => $firstelement,
                'ordering'   => $ordering,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            );

            $model_options_id = DB::table('boat_models_options')->insertGetId($values);
            echo $model_options_id . "\n";

            $specsordering = 0;
            foreach ($specifications as $specification) {

                /*
                                $description = $specification[ 2 ];
                                // $take_percent = $specification[ 5 ];
                                $take_percent = ($boatNo == 3 || $boatNo == 4) ? $specification[ 6] : $specification[ 5 ];
                                $dealer_cost = ($boatNo == 3 || $boatNo == 4) ? $specification[ 9 ] : $specification[ 8 ];
                                $retail_price = ($boatNo == 3 || $boatNo == 4) ? $specification[ 11 ] : $specification[ 10 ];
                                $part_number = ($boatNo == 3 || $boatNo == 4) ? $specification[ 14 ] : $specification[ 13 ];*/

                $description = $specification[ $xlskeys[ 'desckey' ] ];
                $take_percent = $specification[ $xlskeys[ 'takekey' ] ];
                $dealer_cost = $specification[ $xlskeys[ 'dckey' ] ];
                $retail_price = $specification[ $xlskeys[ 'rekey' ] ];
                $part_number = $specification[ $xlskeys[ 'partkey' ] ];

                $specsordering = $specsordering + 1;
                $specvalues = array(
                    'model_options_id' => $model_options_id,
                    'description'      => $description,
                    'take_percent'     => $take_percent,
                    'dealer_cost'      => $dealer_cost,
                    'retail_price'     => $retail_price,
                    'part_number'      => $part_number,
                    'ordering'         => $specsordering,
                    'created_at'       => Carbon::now(),
                    'updated_at'       => Carbon::now()
                );
                if ( !empty($description)) {
                    $model_options__specs_id = DB::table('boat_models_options_specifications')->insertGetId($specvalues);
                }
            }
        }


    }
}
