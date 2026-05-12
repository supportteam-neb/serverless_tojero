<?php namespace App\Repositories\Parts;

use Illuminate\Support\Facades\DB;

/**
 * Interface CatalogInterface
 *
 * @package App\Repositories\Parts
 * @author  Aconnect
 */
interface CatalogInterface
{

    /**
     * Get listing from Catalog Model
     *
     * @param string $store
     * @param int    $parts
     * @return void
     */
    public function getListingFromPartModelCategory($store, $parts);

    /**
     * Insert Category
     *
     * @param string $table
     * @param array  $decription
     * @return mixed
     */
    public function addCategories($table, $category);

    /**
     * View Category
     *
     * @param string $table
     * @param string $where
     * @return mixed
     */
    public function getCategories($table, $where);

    /**
     * Insert Description
     *
     * @param string $table
     * @param array  $decription
     * @return mixed
     */
    public function addDescription($table, $decription);

}
