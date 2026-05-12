<?php namespace App\Repositories\Parts;

use Illuminate\Support\Facades\DB;

/**
 * Class CatalogRepository
 *
 * @package App\Repositories\Parts
 * @author  Aconnect
 */
class CatalogRepository implements CatalogInterface
{

    /**
     * Get listing from Catalog Model
     *
     * @param string $store
     * @param int    $parts
     * @return void
     */
    public function getListingFromPartModelCategory($store, $parts)
    {
        return DB::select("SELECT manufacturer_id FROM part_catalog_category WHERE category IN ('$store') AND manufacturer_id='parts'");
    }

    /**
     * Insert Category
     *
     * @param string $table
     * @param array  $decription
     * @return mixed
     */
    public function addCategories($table, $category)
    {
        return DB::table($table)->insert($category);
    }

    /**
     * View Category
     *
     * @param string $table
     * @param string $where
     * @return mixed
     */
    public function getCategories($table, $where)
    {
        return DB::table($table)->select('id', 'category')->whereIn('id', $where)->get();
    }

    /**
     * Insert Description
     *
     * @param string $table
     * @param array  $category
     * @return mixed
     */
    public function addDescription($table, $description)
    {
        return DB::table($table)->insert($description);
    }
}

