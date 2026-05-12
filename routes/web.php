<?php


use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\DropdownController;
use App\Http\Controllers\Admin\AdminServicesController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\WarrantyClaimsController;
use App\Http\Controllers\WarrantyClaimsAdminController;
use Illuminate\Support\Facades\Session;
use Modules\BoatModule\Http\Controllers\BoatModuleController;
use Modules\BoatModule\Http\Controllers\BoatYearsController;
use Modules\BoatModule\Http\Controllers\BoatModelsController;
use Modules\BoatModule\Http\Controllers\BoatOrdersController;
use Modules\AdminDashboard\Http\Controllers\AdminDashboardController;
use Modules\BoatModule\Http\Controllers\BoatChildModelsOptionsController;
use App\Http\Controllers\User\UserServicesController;
use App\Http\Controllers\LibrariesController;
use App\Http\Controllers\ColorCodeController;
use App\Http\Controllers\EmailPreferences;
use App\Http\Controllers\MarketPlace;
use App\Http\Controllers\MarketPlaceAdmin;
use App\Http\Controllers\ProspectiveDealersController;
use App\Http\Controllers\CRM\CrmProspect;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\BankaccountsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Xero\XeroController;
use App\Http\Controllers\ServiceCommunicationsController;
use App\Http\Controllers\EmailTemplatesController;
use App\Http\Controllers\WarrantyLabor;
use App\Http\Controllers\FieldController;

//use App\Http\Controllers\Admin\AdminServicesController;

//Part
use App\Http\Controllers\Parts;
use App\Http\Controllers\ViewModelController;
use App\Http\Controllers\AdminViewModelController;
use App\Http\Controllers\NotificationAdminController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\FormBuilderController;
use App\Http\Controllers\HeaderSettingsController;
use App\Http\Controllers\Parts\AddPartsQuote;
use App\Http\Controllers\Parts\PartQuoteAdminDashboardController;
use App\Http\Controllers\AgreementFormController;
use App\Http\Controllers\BoatOrderAgreementController;
use App\Http\Controllers\WarrantyProductController;
use App\Http\Controllers\LabelChangeController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\OtpLoginController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\DealerAssistanceController;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;


Route::get('/css/{path}', function ($path) {
    $fullPath = public_path("css/$path");

    if (!file_exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Content-Type' => 'text/css'
    ]);
})->where('path', '.*');
Route::get('/js/{path}', function ($path) {
    $fullPath = public_path("js/$path");

    if (!file_exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Content-Type' => 'application/javascript'
    ]);
})->where('path', '.*');

Route::get('/img/{path}', function ($path) {
    return response()->file(public_path("img/$path"));
})->where('path', '.*');

Route::get('/favicon.ico', function () {
    return response()->file(public_path('favicon.ico'));
});

Route::get('/test', function () {

    // DB Test
    try {
        DB::connection()->getPdo();
        $db = 'OK';
    } catch (\Throwable $e) {
        $db = 'FAIL: ' . $e->getMessage();
    }

    // Internet Test
    try {
        $response = Http::timeout(10)->get('https://www.google.com');
        $google = $response->successful() ? 'OK' : 'FAIL';
    } catch (\Throwable $e) {
        $google = 'FAIL: ' . $e->getMessage();
    }

    return response()->json([
        'db' => $db,
        'google' => $google,
    ]);
});

Route::get('/internet-test', function () {
    try {
        return file_get_contents('https://www.google.com');
    } catch (\Exception $e) {
        print_r($e->getMessage()); die;
    }
});

Route::group(['middleware' => ['web', 'auth', 'DatabaseChanger']], function () {


    // routes/web.php

    Route::prefix('dealerassistance')->group(function () {
        Route::post('/chat', [DealerAssistanceController::class, 'chat']);
        Route::post('/reset', [DealerAssistanceController::class, 'reset']);
        Route::post('/dropzone-store', [DealerAssistanceController::class, 'dropzoneStore']);
    });
    Route::post('/parts/dropzone-store', [\App\Services\DealerAssistance\PartOrderFlow::class, 'dropzoneStore']);
    Route::post('/chat/feedback',[ChatController::class,'feedback']);

    Route::post('/chat/save-feedback',[ChatController::class,'saveFeedback']);

    Route::get('/chat/logs',[ChatController::class,'logs']);
    Route::get('/chat/analytics', [ChatController::class,'analytics']);

    Route::get('/labelchange', [LabelChangeController::class, 'index'])->name('labels.index');
    Route::post('/labelchange/update', [LabelChangeController::class, 'update'])->name('labels.update');

    Route::get('/warrantyproducts', [WarrantyProductController::class, 'index'])->name('warrantyproducts.index');
    Route::post('/warrantyproducts', [WarrantyProductController::class, 'store'])->name('warrantyproducts.store');
    Route::patch('/warrantyproducts/{id}',
        [WarrantyProductController::class, 'update'])->name('warrantyproducts.update');
    Route::delete('/warrantyproducts/{id}',
        [WarrantyProductController::class, 'destroy'])->name('warrantyproducts.destroy');

    Route::post('product/fetch-states', [DropdownController::class, 'fetchState']);

    Route::post('product/fetch-cities', [DropdownController::class, 'fetchCity']);
    Route::post('product/fetch-years', [BoatYearsController::class, 'fetchYears']);
    Route::post('product/product-fetch-years', [BoatOrdersController::class, 'boatFetchYears']);
    Route::post('product/fetch-models', [BoatModelsController::class, 'fetchModels']);
    Route::post('product/fetch-model-option', [BoatModelsController::class, 'fetchModelsOptions']);
    Route::post('product/fetch-model-child-option',
        [BoatChildModelsOptionsController::class, 'fetchChildModelsOptions']);
    Route::post('product/fetch-model-option-specs', [BoatModelsController::class, 'fetchModelsOptionsSpecs']);
    Route::post('product/fetch-model-child-option-specs',
        [BoatChildModelsOptionsController::class, 'fetchChildModelsOptionsSpecs']);
    Route::post('product/fetch-model-base-price', [BoatModelsController::class, 'fetchModelsBasePrice']);

    // Bulk update search form
    Route::get(
        '/product-models/bulk-price-update',
        [BoatModelsController::class, 'bulkPriceUpdate']
    )->name('productmodels.bulk.update.form');

    // Search & preview (EXACT match)
    Route::post(
        '/product-models/bulk-price-preview',
        [BoatModelsController::class, 'bulkPreview']
    )->name('productmodels.bulk.preview');

    // Confirm & update
    Route::post(
        '/product-models/bulk-price-update',
        [BoatModelsController::class, 'bulkUpdate']
    )->name('productmodels.bulk.update');
    Route::post(
        '/product-models/bulk-name-update',
        [BoatModelsController::class, 'bulkUpdateName']
    )->name('productmodels.bulk.update.name');


    Route::get('product/fetch-shipping-method', [UserController::class, 'fetchShippingMethod']);
    Route::post('product/fetch-parents-users', [UserController::class, 'fetchParentUser']);

    Route::get('company/createcompanyuser',
        [UserController::class, 'createcompanyuser'])->name('user.createcompanyuser');
    Route::post('company/storecompanyuser', [UserController::class, 'storecompanyuser'])->name('user.storecompanyuser');
    Route::post('company/updatechildpermissions/{id}',
        [UserController::class, 'UpdateChildPermissions'])->name('user.updatechildpermissions');
    Route::post('company/updatechild/{id}',
        [UserController::class, 'updatecompanyuser'])->name('user.updatecompanyuser');
    Route::post('users/assigndealer', [UserController::class, 'AssignDealer'])->name('user.assigndealer');
    Route::post('xero/updatecontact/{id}',
        [UserController::class, 'updatexerocontact'])->name('user.updatexerocontact');
    Route::get('company/home', [UserController::class, 'companyindex'])->name('user.companyindex');

    Route::get('company/{id}/editcompanyuser',
        [UserController::class, 'editcompanyuser'])->name('user.editcompanyuser');

    Route::post('users/storecompanyuseraddchilduser', [UserController::class, 'AddChildUser']);
    Route::post('users/deletechilduser', [UserController::class, 'DeleteChildUser']);

    Route::post('users/editchilduser', [UserController::class, 'EditChildUser']);

    Route::post('product/fetch-models-options', [BoatOrdersController::class, 'fetchModelsOptions']);
    Route::post('product/fetch-product-order-insert', [BoatOrdersController::class, 'fetchModelsInsert']);
    Route::post('product/fetch-product-order-edit', [BoatOrdersController::class, 'fetchModelsEdit']);
    Route::post('product/fetch-product-order-cancel', [BoatOrdersController::class, 'fetchModelsCancel']);
    Route::post('order/edit-orders', [AdminDashboardController::class, 'action']);
    Route::post('invoice/transactions', [AdminDashboardController::class, 'InvoiceTransactions']);
    Route::post('TransactionsBoat/edit', [AdminDashboardController::class, 'EditInvoiceTransactions']);
    Route::post('transactions/delete', [AdminDashboardController::class, 'TransactionDelete']);
    Route::post('transactions/refund', [AdminDashboardController::class, 'RefundDelete']);
    Route::post('Orders/OrderDelete',
        [AdminDashboardController::class, 'DeleteOrder'])->name('admindashboard.deleteorderboats');
    Route::post('product/OrderSummary', [AdminDashboardController::class, 'OrderSummary']);

    Route::get('/admindashboard/createquote',
        [AdminDashboardController::class, 'createquote'])->name('admindashboard.createquote');

    Route::post('invoice/SummaryUpdate', [AdminDashboardController::class, 'SummaryUpdate']);

    Route::post('product/GetChildProduct', [BoatOrdersController::class, 'GetChildProduct']);

    Route::post('product/GetChildProductQuote', [BoatOrdersController::class, 'GetChildProductQuote']);

    Route::post('product/StoreChildProduct', [BoatOrdersController::class, 'StoreChildProduct']);

    Route::post('product/StoreChildProductquote', [BoatOrdersController::class, 'StoreChildProductquote']);

    Route::post('product/fetch-product-quote-insert', [BoatOrdersController::class, 'fetchModelsInsertQuote']);

    Route::post('product/GetSchedule', [AdminDashboardController::class, 'Schedule'])->name('admindashboard.schedule');
    Route::post('product/UpdateSchedule',
        [AdminDashboardController::class, 'UpdateSchedule'])->name('admindashboard.updateschedule');
    Route::post('/set-width-of-column/{length}',
        [AdminDashboardController::class, 'setWidthOfColumn'])->name('admindashboard.setWidthOfColumn');
    Route::post('/set-width-of-column',
        [AdminDashboardController::class, 'setWidthOfColumnNew'])->name('admindashboard.setWidthOfColumn');
    Route::get('/get-width-of-column',
        [AdminDashboardController::class, 'getWidthOfColumn'])->name('admindashboard.getWidthOfColumn');

    Route::post('product/GetTransfer',
        [AdminDashboardController::class, 'OrderTransfer'])->name('admindashboard.ordertransfer');
    Route::post('product/UpdateTransfer', [AdminDashboardController::class, 'UpdateTransfer']);

    Route::post('Orders/UpdateRest/{id}',
        [AdminDashboardController::class, 'UpdateRest'])->name('admindashboard.updaterest');

    Route::post('Columns/Sorting', [AdminDashboardController::class, 'ColumnsSorting']);

    Route::post('product/GetBoatSchedule', [BoatOrdersController::class, 'Schedule'])->name('product-orders.schedule');

    Route::post('product/UpdateBoatSchedule',
        [BoatOrdersController::class, 'UpdateSchedule'])->name('product-orders.updateschedule');

    Route::post('product-quote/updatequote/{id}',
        [BoatOrdersController::class, 'updatequote'])->name('product-quote.updatequote');

    Route::post('/productquote/ConvertoInvoice',
        [BoatOrdersController::class, 'ConvertoInvoice'])->name('product-quote.converttoinvoice');


    Route::post('/partquote/ConvertoInvoice',
        [PartQuoteAdminDashboardController::class, 'convertToOrder'])->name('part-quote.converttoinvoice');

    Route::post('product/RefundDD', [AdminDashboardController::class, 'RefundDD']);
    Route::post('invoice/Refund', [AdminDashboardController::class, 'AddRefundTrans']);

    Route::post('ModelSpecs/edit', [BoatModelsController::class, 'ModelSpecsEdit'])->name('ModelSpecs/edit');
    Route::post('ModelChildSpecs/edit',
        [BoatChildModelsOptionsController::class, 'ModelChildSpecsEdit'])->name('ModelChildSpecs/edit');
    Route::post('ModelBase/edit', [BoatModelsController::class, 'ModelEditBase'])->name('ModelBase/edit');

    Route::post('ModelOptions/edit', [BoatModelsController::class, 'ModelOptionsEdit'])->name('ModelOptions/edit');

    Route::post('ModelChildOptions/edit',
        [BoatChildModelsOptionsController::class, 'ModelChildOptionsEdit'])->name('ModelChildOptions/edit');

    Route::post('ModelChildOptions/delete', [BoatChildModelsOptionsController::class, 'ModelChildOptionsDelete']);

    Route::post('ModelSpecs/add-new', [BoatModelsController::class, 'ModelSpecsAddNew']);
    Route::post('ModelChildSpecs/add-new', [BoatChildModelsOptionsController::class, 'ModelChildSpecsAddNew']);
    Route::post('modelspecs/GetAttachments', [BoatModelsController::class, 'GetAttachmentsModels']);

    Route::post('modelspecs/GetAttachmentsCategory', [BoatModelsController::class, 'GetAttachmentsModelsCategory']);

    Route::get('/getAllPartsList', [Parts\CatalogController::class, 'getAllPartsList'])->name('getAllPartsList');


    Route::post('partsmodels/GetAttachmentsImages', [Parts\CatalogController::class, 'GetAttachmentsImages']);
    Route::get('catlog/UpdatePartImages', [Parts\CatalogController::class, 'UpdatePartsImageTable']);
    Route::get('/run-one-time-image-upload', [Parts\CatalogController::class, 'oneTimeImageUploadFromExcel']);


    Route::post('/parts/update-parts-view', [Parts\CatalogController::class, 'UpdatePartsView']);

    Route::post('/upload-images-modeloptions', [Parts\CatalogController::class, 'uploadImagesModelOptions']);

    Route::post('/parts/update-parts-backorder', [Parts\CatalogController::class, 'UpdatePartsBackOrder']);

// web.php
    Route::post('/modelspecs/insert-image-link',
        [Parts\CatalogController::class, 'insertImageLink'])->name('modelspecs.insertImageLink');
    Route::post('/PartsModelSpecs/DeleteImageLink',
        [PartsModelSpecsController::class, 'deleteImageLink'])->name('modelspecs.deleteImageLink');


    Route::post('ModelSpecs/delete-specs', [BoatModelsController::class, 'ModelSpecsDelete']);
    Route::post('ModelChildSpecs/delete-specs', [BoatChildModelsOptionsController::class, 'ModelChildSpecsDelete']);

    Route::post('product/InserNewModelOptions', [BoatModelsController::class, 'InserNewModelOptions']);
    Route::post('product/InserNewChildModelOptions',
        [BoatChildModelsOptionsController::class, 'InserNewChildModelOptions']);

    Route::post('ModelOptions/delete', [BoatModelsController::class, 'ModelOptionsDelete']);

    Route::get('productmodels/updatemodels', [
        BoatModelsController::class,
        'UpdateModels'
    ])->name('productmodels.updatemodels')->middleware('permission:boat-model-update');

    Route::get('productmodels/updatechildmodel',
        [
            BoatChildModelsOptionsController::class,
            'UpdateChildModels'
        ])->name('productchildmodels.updatechildmodel')->middleware('permission:boat-model-child-update');

    Route::post('productmodels/storeupdatemodels',
        [BoatModelsController::class, 'StoreUpdateModels'])->name('productmodels.storeupdatemodels');

    Route::post('productmodels/reorder',
        [BoatModelsController::class, 'UpdateModelsOrdering'])->name('product-model.ordering');

    Route::post('productmodelsspecs/reorder',
        [BoatModelsController::class, 'UpdateModelSpecsOrdering'])->name('product-model-specs.ordering');

    Route::post('productmodelschild/reorder',
        [BoatChildModelsOptionsController::class, 'UpdateModelsOrdering'])->name('product-model-child.ordering');

    Route::post('productmodelschildspecs/reorder',
        [
            BoatChildModelsOptionsController::class,
            'UpdateModelSpecsOrdering'
        ])->name('product-model-child-specs.ordering');

    Route::get('/admindashboard/search', [AdminDashboardController::class, 'index'])->name('admindashboard');
    Route::post('/admindashboard/customsearch',
        [AdminDashboardController::class, 'Search'])->name('admindashboard.customsearch');

    Route::post('/admindashboard/customsearchquote',
        [AdminDashboardController::class, 'QuoteSearch'])->name('admindashboard.customsearchquote');

    Route::post('/admindashboard/filtersearch',
        [AdminDashboardController::class, 'FilterSearch'])->name('admindashboard.filtersearch');


    Route::post('/admindashboard/deletesearch',
        [AdminDashboardController::class, 'DeleteSearch'])->name('admindashboard.deletesearch');

    Route::post('/prospect/deletesearch',
        [CrmProspect::class, 'DeleteSearchProspect'])->name('prospect.deletesearch');

    Route::post('/crm/deletesearch',
        [CrmProspect::class, 'DeleteSearchCRM'])->name('crm.deletesearch');

    Route::post('/customer/deletesearch',
        [CustomerController::class, 'DeleteSearchCustomer'])->name('customer.deletesearch');

    Route::post('/product-orders/customsearch',
        [BoatOrdersController::class, 'Search'])->name('product-order.customsearch');
    Route::post('/product-orders/customquotesearch',
        [BoatOrdersController::class, 'QuoteSearch'])->name('product-order.customquotesearch');

    Route::get('/product-orders/{id}/editquote',
        [BoatOrdersController::class, 'editquote'])->name('product-order.editquote');

    Route::get('/admindashboard/{id}/editquote',
        [AdminDashboardController::class, 'editquote'])->name('admindashboard.editquote');
    Route::post('/admin-dashboard/updatequote/{id}',
        [AdminDashboardController::class, 'updatequote'])->name('admin-dashboard.updatequote');
    Route::post('/product-orders/updatequote',
        [BoatOrdersController::class, 'updatequote'])->name('product-order.updatequote');

    Route::post('/product-orders/filtersearch',
        [BoatOrdersController::class, 'FilterSearch'])->name('product-order.filtersearch');

    Route::post('product-orders/add-custom-items',
        [BoatOrdersController::class, 'CustomBoatItems'])->name('product-order.addcustom');
    Route::post('product-orders/delete-custom-items',
        [BoatOrdersController::class, 'CustomBoatItemsDelete'])->name('product-order.deletecustom');

    Route::post('product-quote/add-custom-items',
        [BoatOrdersController::class, 'CustomQuoteItems'])->name('product-quote.addcustom');
    Route::post('product-quote/delete-custom-items',
        [BoatOrdersController::class, 'CustomQuoteItemsDelete'])->name('product-quote.deletecustom');

    Route::get('/product-orders/{id}/pdfquote',
        [BoatOrdersController::class, 'pdfquote'])->name('product-quote.pdfquote');

    Route::get('/product-orders/createquote',
        [BoatOrdersController::class, 'createquote'])->name('product-order.createquote');
    Route::get('/product-orders/quoteindex',
        [BoatOrdersController::class, 'quoteindex'])->name('product-order.quoteindex');

    Route::get('/admindashboard/quoteindex',
        [AdminDashboardController::class, 'quoteindex'])->name('admindashboard.quoteindex');

    Route::get('/product/orders-stats', [HomeController::class, 'getOrdersStats']);


    //Downloading all Files From Marketplace Media
    Route::get('/product-orders/{id}/download-all', [BoatOrdersController::class, 'downloadAll']);
    Route::post('/product/product-orders/marketplace/delete-all', [BoatOrdersController::class, 'deleteAllImages']);
    Route::post('/product/product-orders/marketplace/delete-all-except-last',
        [BoatOrdersController::class, 'deleteImagesExceptLast']);

    Route::post('BoatOrders/OrderDelete', [BoatOrdersController::class, 'DeleteOrder']);
    Route::post('BoatOrders/QuoteDelete', [BoatOrdersController::class, 'QuoteDelete']);
    Route::post('/account/search', [BankaccountsController::class, 'AccountSearch'])->name('account.search');
    Route::post('/user/search', [UserController::class, 'UserSearch'])->name('user.search');
    Route::post('/admin/search', [UserController::class, 'adminSearch'])->name('admin.search');
    Route::post('/admin/filtersearch', [UserController::class, 'adminFilterSearch'])->name('admin.filterSearch');

    Route::post('/user/companysearch', [UserController::class, 'UserSearchCompany'])->name('user.searchcompany');
    Route::post('/user/filtersearch', [UserController::class, 'FilterSearch'])->name('User.filtersearch');
    Route::post('/users/delete', [UserController::class, 'UserDelete'])->name('users.delete');

    Route::post('/users/banned', [UserController::class, 'UserBanned'])->name('users.banned');
    Route::get('users/ipblocking', [UserController::class, 'IpBlocking'])->name('users.ipblocking');
    Route::post('/users/unblock/{id}', [UserController::class, 'UnBlockIP'])->name('users.unblock');
    Route::post('/accounts/delete', [BankaccountsController::class, 'AccountDelete'])->name('accounts.delete');

    Route::post('/users/enableuser', [UserController::class, 'UserEnable'])->name('users.enableuser');

    Route::get('users/{id}/email', [UserController::class, 'sendEmail'])->name('user.email');

    Route::get('users/child', [UserController::class, 'ChildUsers'])->name('users.child');

    Route::get('users/dealers', [UserController::class, 'Dealerindex'])->name('users.dealers');

    Route::post('/users/getchild', [UserController::class, 'UserCompanyChild'])->name('users.getchilds');
    Route::post('/users/deletesearch',
        [UserController::class, 'DeleteSearch'])->name('users.deletesearch');

    Route::post('/users/deletesearchdealer',
        [UserController::class, 'DeleteSearchDealer'])->name('users.deletesearchdealer');

    Route::post('/customer/customsearch',
        [CustomerController::class, 'Search'])->name('customer.customsearch');
    Route::post('/customer/filtersearch',
        [CustomerController::class, 'FilterSearch'])->name('customer.filtersearch');

    Route::post('/crm/customsearch',
        [CrmProspect::class, 'Search'])->name('prospect.customsearch');

    Route::post('/crm/dealersearch',
        [CrmProspect::class, 'DealerSearch'])->name('prospect.dealersearch');

    Route::post('/crm/filtersearch',
        [CrmProspect::class, 'FilterSearch'])->name('prospect.filtersearch');

    Route::post('/credits/add-new-credit',
        [UserController::class, 'AddNewCredits'])->name('users.addnewcredits');

    Route::post('/credits/edit-new-credit',
        [UserController::class, 'EditNewCredits'])->name('users.editnewcredits');

    Route::post('/credits/delete-credit',
        [UserController::class, 'DeleteCredits'])->name('users.deletecredits');

    Route::post('/customerapi/search-product-hull-id',
        [CustomerController::class, 'SearchByHullId']);

    Route::post('/customerapi/search-hull-order',
        [CustomerController::class, 'SearchHullOrder']);

    Route::post('/customerapi/search-product-order',
        [CustomerController::class, 'SearchProductOrder']);

    Route::post('/customerapi/transfer-product-order',
        [CustomerController::class, 'TransferProductOrder'])->name('customer.transferproducts');

    Route::post('/customerapi/add-products',
        [CustomerController::class, 'AddProductsCustomer'])->name('customer.addproducts');

    Route::post('/customerapi/transfer-product-order-customer',
        [CustomerController::class, 'TransferProductDealerOrder'])->name('customer.transferproductscustomer');

    Route::get('/customerapi/transferproducts',
        [CustomerController::class, 'TransferProductDealers'])->name('customer.transferproductsdealer');

    Route::get('/customerapi/transferproductscustomer',
        [CustomerController::class, 'TransferProductCustomers'])->name('customer.transfer');

    Route::post('/customerapi/add-products-customer',
        [CustomerController::class, 'AddProductsDealerCustomer'])->name('customer.addproductscustomer');

    Route::get('/customer/home',
        [App\Http\Controllers\CustomerController::class, 'Dealerindex'])->name('customer.home');
    Route::get('/prospect/home', [App\Http\Controllers\CRM\CrmProspect::class, 'Dealerindex'])->name('prospect.home');
    Route::get('/prospect/customprospect',
        [App\Http\Controllers\CRM\CrmProspect::class, 'Customindex'])->name('prospect.customprospect');
    Route::get('/prospect/customprospect/{id}',
        [App\Http\Controllers\CRM\CrmProspect::class, 'EditCustomProspect'])->name('prospect.editcustomprospect');

    Route::get('/crm/editcrmform',
        [App\Http\Controllers\CRM\CrmProspect::class, 'EditCRMFrom'])->name('crm.editcrmform');

    Route::post('/prospect/updatecustomprospect/{customer}',
        [CrmProspect::class, 'UpdateCustomProspect'])->name('prospect.updatecustomprospect');

    Route::post('/prosprect/MovetoCRM',
        [CrmProspect::class, 'MovetoCRM']);

    Route::post('/customer/dealercustomsearch',
        [CustomerController::class, 'DealerSearch'])->name('customer.dealersearch');

    Route::get('/customer/createcustomer',
        [CustomerController::class, 'CreateCustomer'])->name('customer.createcustomer');
    Route::get('/prospect/createprospect',
        [CrmProspect::class, 'CreateProspect'])->name('prospect.createprospect');

    Route::get('/prospect/createcustomprospect',
        [CrmProspect::class, 'CreateCustomProspect'])->name('prospect.createcustomprospect');

    Route::post('/customer/storecustomer',
        [CustomerController::class, 'StoreCustomer'])->name('customer.storecustomer');
    Route::post('/prospect/storecustomer',
        [CrmProspect::class, 'StoreProspect'])->name('prospect.storeprospect');

    Route::post('/prospect/storecustomprospect',
        [CrmProspect::class, 'StoreCustomProspect'])->name('prospect.storecustomprospect');

    Route::get('customer/{customer}/editcustomer', [App\Http\Controllers\CustomerController::class, 'editcustomer']);

    Route::get('prospect/{prospect}/editprospect', [App\Http\Controllers\CRM\CrmProspect::class, 'editprospect']);

    Route::post('/customerapi/updatecustomer/{customer}',
        [CustomerController::class, 'UpdateCustomer'])->name('customer.updatecustomer');


    Route::post('/warrantyclaim/search-hull-order',
        [WarrantyClaimsController::class, 'SearchHullOrder']);
    Route::post('/warrantyclaim/search-hull-order-quick',
        [WarrantyClaimsController::class, 'SearchHullOrderQuick']);

    Route::post('/warrantyclaim/search-parts',
        [WarrantyClaimsController::class, 'SearchParts']);

    Route::post('/warrantyapi/add-part-warranty',
        [WarrantyClaimsController::class, 'AddPartWarranty']);

    Route::post('/warrantyapi/add-new-custom-part',
        [WarrantyClaimsController::class, 'AddNewPartWarranty']);

    Route::post('/warrantyapi/delete-parts',
        [WarrantyClaimsController::class, 'DeletePartWarranty']);
    Route::post('/warrantyapi/edit-parts',
        [WarrantyClaimsController::class, 'EditPartWarranty']);

    Route::post('/warrantyapi/add-shipping-cost',
        [WarrantyClaimsController::class, 'AddShippingCosts']);


    Route::post('/parts/delete-trackingid',
        [WarrantyClaimsAdminController::class, 'DeletePartTracking']);

    Route::post('/warrantyapi/change-shipping-address/{id}/{warrantyid}',
        [WarrantyClaimsController::class, 'SelectShippingAddress']);

    Route::post('/warrantyapi/fetch-labor-items',
        [WarrantyClaimsController::class, 'fetchLaborItem']);

    Route::post('/warrantyapi/fetch-labor-hours',
        [WarrantyClaimsController::class, 'fetchLaborHours']);
    Route::post('/warrantyapi/add-new-labor',
        [WarrantyClaimsController::class, 'AddNewLabor']);

    Route::post('/warrantyapi/edit-labor-item',
        [WarrantyClaimsController::class, 'EditLaborItem']);


    Route::post('/warrantyapi/delete-labor',
        [WarrantyClaimsController::class, 'DeleteLaborWarranty']);

    Route::post('/warrantyapi/delete-attachment',
        [WarrantyClaimsController::class, 'DeleteAttachmentWarranty']);

    Route::post('/admindocument/delete-attachment',
        [AdminDashboardController::class, 'DeleteAttachmentAdminDocument']);

    // routes/web.php
    Route::get('/dealer/{id}/boats', [AdminDashboardController::class, 'getBoats']);
    Route::get('/dealerwarranty/{id}/boats', [AdminDashboardController::class, 'getBoatsWarranty']);

    Route::get('/dealer/{id}/parts', [AdminDashboardController::class, 'getParts']);


    Route::post('/partsapi/delete-attachment',
        [Parts\AddPartsOrder::class, 'DeleteAttachmentParts']);

    Route::post('/warrantyapi/add-new-note',
        [WarrantyClaimsController::class, 'AddNewNote']);

    Route::post('/adminnotes/add-new-note',
        [Parts\PartAdminDashboardController::class, 'AddAdminNewNote']);

    Route::post('/adminnotes/delete-notes',
        [Parts\PartAdminDashboardController::class, 'DeleteAdminNotes']);

    Route::post('/warrantyapi/note-mail',
        [WarrantyClaimsController::class, 'SendNoteEmail']);

    Route::post('/warrantyapi/delete-notes',
        [WarrantyClaimsController::class, 'DeleteNotes']);

    Route::post('/partnotes/add-new-note',
        [Parts\AddPartsOrder::class, 'AddNewNote']);

    Route::post('/partnotes/note-mail',
        [Parts\AddPartsOrder::class, 'SendNoteEmail']);

    Route::post('/partnotes/delete-notes',
        [Parts\AddPartsOrder::class, 'DeleteNotes']);


    Route::post('/generalnotes/add-new-note',
        [AdminDashboardController::class, 'AddNewNote']);


    Route::post('/generalnotes/delete-notes',
        [AdminDashboardController::class, 'DeleteNotes']);


    Route::post('/customernotes/add-new-note', [CustomerController::class, 'AddNewNote']);

    Route::post('/customcustomernotes/add-new-note', [CrmProspect::class, 'AddNewNote']);

    Route::post('/customernotes/note-mail', [CustomerController::class, 'SendNoteEmail']);

    Route::post('/customernotes/delete-notes', [CustomerController::class, 'DeleteNotes']);

    Route::post('/customcustomernotes/delete-notes', [CrmProspect::class, 'DeleteNotes']);


    Route::post('/warrantyapi/delete-shipping-cost',
        [WarrantyClaimsController::class, 'DeleteShippingCost']);

    Route::post('/prospectivedealer/dropzone',
        [ProspectiveDealersController::class, 'dropzoneStore'])->name('prospectivedealer.storeDropzone');

    Route::post('prospectivedealer/GetAttachments', [ProspectiveDealersController::class, 'GetAttachments']);

    Route::post('/parospective/delete-attachment',
        [ProspectiveDealersController::class, 'DeleteAttachmentProspective']);

    Route::post('/prospective/add-new-note', [ProspectiveDealersController::class, 'AddNewNote']);

    Route::post('/prospective/delete-notes', [ProspectiveDealersController::class, 'DeleteNotes']);
    Route::post('/prospective/savebailment', [ProspectiveDealersController::class, 'SaveBailments']);

    Route::post('/prospective/editbailment', [ProspectiveDealersController::class, 'EditBailments']);

    Route::post('/prospective/deletebailment', [ProspectiveDealersController::class, 'DeleteBailments']);

    Route::post('/prospective/change-status', [ProspectiveDealersController::class, 'StatusUpdate']);


    Route::post('/prospective/note-mail', [ProspectiveDealersController::class, 'SendNoteEmail']);


    Route::post('/prospective/storedealership',
        [ProspectiveDealersController::class, 'StoreDealerForm'])->name('dealership.store');

    Route::post('/prospective/admin-note-mail', [ProspectiveDealersController::class, 'SendNoteEmailAdmin']);

    Route::get('/prospective/{id}/pdf', [ProspectiveDealersController::class, 'pdf'])->name('prospectivedealer.pdf');

    Route::get('/dealershipform/{id}/edit',
        [ProspectiveDealersController::class, 'editdealershipadmin'])->name('prospectivedealer.editdealershipadmin');

    Route::get('/editadminprospect/editform',
        [ProspectiveDealersController::class, 'EditProspectiveDealerFrom'])->name('editadminprospect.editform');

    Route::get('/admindashboard/received/editreceivedform',
        [AdminDashboardController::class, 'EditReceivedFrom'])->name('admindashboard.editreceivedform');

    Route::post('admin/form-texts',
        [ProspectiveDealersController::class, 'updateFrmFields'])->name('admin.form_texts.update');

    Route::post('admin/save-content',
        [ProspectiveDealersController::class, 'saveContent'])->name('admin.form_texts.save');


    Route::post('/marketplace/dropzone',
        [MarketPlace::class, 'dropzoneStore'])->name('marketplace.storeMediaFiles');

    Route::post('/boatmarketplace/dropzone',
        [AdminDashboardController::class, 'dropzoneStore'])->name('boatmarketplace.storeMediaFiles');


    Route::get('/marketplace/getMediaAttachments/{id}',
        [MarketPlace::class, 'getAttachments'])->name('marketplace.getMediaAttachments');

    Route::post('/marketplace/DeleteAttachments/{id}',
        [MarketPlace::class, 'DeleteMediaAttachments'])->name('marketplace.DeleteMediaAttachments');

    Route::post('marketplace/AddtoMarket',
        [MarketPlace::class, 'AddtoMarketplace'])->name('marketplace.AddtoMarket');

    Route::post('marketplace/AddtoMarketprice',
        [MarketPlace::class, 'AddtoMarketprice'])->name('marketplace.AddtoMarketprice');
    Route::post('marketplace/AddtoMarketRetailprice',
        [MarketPlace::class, 'AddtoMarketRetailprice'])->name('marketplace.AddtoMarketRetailprice');

    Route::post('marketplace/MarketplaceNotes',
        [MarketPlace::class, 'MarketplaceNotes'])->name('marketplace.MarketplaceNotes');


    Route::post('marketplace/RemoveFromMarket',
        [MarketPlace::class, 'RemoveFromMarketplace'])->name('marketplace.RemoveFromMarket');

    Route::post('/marketplace/delete-attachment',
        [MarketPlace::class, 'DeleteAttachmentsMarketplace']);

    Route::post('/marketplace/GetAttachments',
        [MarketPlace::class, 'GetAttachmentsMarketplace']);

    Route::post('/marketplace/setdefault',
        [MarketPlace::class, 'SetMarketplaceDefaultMedia']);

    Route::post('/marketplace/interested',
        [MarketPlace::class, 'InterestedOrders']);
    Route::post('/marketplace/notinterested',
        [MarketPlace::class, 'NotInterestedOrders']);


    Route::post('/marketplaceadmin/eligiblecustomers',
        [MarketPlaceAdmin::class, 'EligibleCustomers']);

    Route::post('Markeplace/Search',
        [MarketPlace::class, 'MarketplaceSearch'])->name('marketplace.search');
    Route::post('MarkeplaceAdmin/Search',
        [MarketPlaceAdmin::class, 'MarketplaceAdminSearch'])->name('marketplaceadmin.search');

    Route::post('MarkeplaceAdmin/AddtoVerified',
        [MarketPlaceAdmin::class, 'AddtoVerified'])->name('marketplaceadmin.addtoverify');

    Route::post('/marketplaceadmin/interested',
        [MarketPlaceAdmin::class, 'MarketplaceInterestedOrders']);


    Route::post('/warrantyclaim/dropzone',
        [WarrantyClaimsController::class, 'dropzoneStore'])->name('warrantyclaimdropzone.storeDropzone');
    Route::post('/parts/dropzone',
        [Parts\AddPartsOrder::class, 'dropzoneStore'])->name('partsdropzone.storeDropzone');

    Route::post('/adminimages/dropzone',
        [AdminDashboardController::class, 'dropzoneStoreimages'])->name('imagesdropzone.storeimagesDropzone');

    Route::post('/customerdropzone/dropzone',
        [CustomerController::class, 'dropzoneStore'])->name('customerdropzone.storeDropzone');

    Route::post('customerapi/GetAttachments', [CustomerController::class, 'GetAttachments']);
    Route::post('/customerapi/delete-attachment',
        [CustomerController::class, 'DeleteAttachmentCustomer']);

    Route::get('/customerapi/downloadall/{file}', [CustomerController::class, 'DownloadAll']);
    Route::post('customerapi/GetMatchedBoats', [CustomerController::class, 'GetMatchedBoats']);

    Route::get('/warrantyclaim/getAttachments/{id}',
        [WarrantyClaimsController::class, 'getAttachments'])->name('warrantyclaimdropzone.getAttachments');

    Route::post('/warrantyclaim/DeleteAttachments/{id}',
        [WarrantyClaimsController::class, 'DeleteAttachments'])->name('warrantyclaimdropzone.DeleteAttachments');


    Route::post('/warrantyclaim/search', [WarrantyClaimsController::class, 'Search'])->name('warranty.customsearch');

    Route::post('/warrantyclaim/checkboatrecieved',
        [WarrantyClaimsController::class, 'CheckBoatRecieved'])->name('warranty.checkboatrecieved');

    Route::post('/warrantyclaimadmin/search',
        [WarrantyClaimsAdminController::class, 'Search'])->name('warrantyadmin.customsearch');

    Route::post('/warrantyclaimadmin/filtersearch',
        [WarrantyClaimsAdminController::class, 'FilterSearch'])->name('warrantyadmin.filtersearch');

    Route::post('Warranty/OrderDelete',
        [WarrantyClaimsAdminController::class, 'DeleteWarrantyOrder'])->name('warrantyadmin.deleteorderboats');

    Route::post('Warranty/DeleteSearch',
        [WarrantyClaimsAdminController::class, 'DeleteSearch'])->name('warrantyadmin.deletesearch');

    Route::post('partadmin/DeleteSearch',
        [Parts\PartAdminDashboardController::class, 'DeleteSearch'])->name('partadmin.deletesearch');

    Route::get('/warrantyclaim/labor', [WarrantyClaimsController::class, 'Labor'])->name('warrantyclaims.labor');
    Route::post('/warrantyclaim/storelabor',
        [WarrantyClaimsController::class, 'StoreLabor'])->name('warrantyclaims.storelabor');

    Route::get('product-orders/priority',
        [BoatOrdersController::class, 'BoatPriority'])->name('product-orders.priority');

    Route::get('product-orders/UpdateoldOrders', [BoatOrdersController::class, 'UpdateoldOrdersFormat']);

    Route::get('product-orders/UpdateChildoldOrders', [BoatOrdersController::class, 'UpdateChildTrailers']);

    Route::get('admindashboard/priority',
        [AdminDashboardController::class, 'BoatAdminPriority'])->name('admindashboard.priority');
    Route::get('productyears/product-list-years',
        [BoatYearsController::class, 'boatListYears'])->name('productyears.product-list-years');
    Route::post('/product/product-year-visible', [BoatYearsController::class, 'boatYearVisible']);
    Route::post('/product/product-year-price', [BoatYearsController::class, 'boatYearPrice']);

    Route::post('/product-orders/prioritydata',
        [BoatOrdersController::class, 'BoatPriorityData'])->name('product-order.prioritydata');

    Route::post('admindashboard/prioritydata',
        [AdminDashboardController::class, 'BoatPriorityData'])->name('admindashboard.prioritydata');


    Route::post('invoice/dcpreferences',
        [AdminDashboardController::class, 'InvoiceDCPreferences']);

    Route::post('invoice/dcpreferencesreset',
        [AdminDashboardController::class, 'InvoiceDCPreferencesReset']);

    Route::post('invoice/Getdcpreferences',
        [AdminDashboardController::class, 'GetInvoiceDCPreferences']);

    Route::post('send/invoiceemail',
        [AdminDashboardController::class, 'SendInvoiceEmail'])->name('admindashboard.invoiceemail');

    Route::post('sendpart/invoiceemail',
        [App\Http\Controllers\Parts\PartAdminDashboardController::class, 'SendInvoiceEmail']);
    Route::post('/admin/send-credit-email', [UserController::class, 'sendCreditEmail']);

    Route::get('productmodels/editbase', [
        BoatModelsController::class,
        'editbase'
    ])->name('productmodels.editbase')->middleware('permission:boat-model-price');

    Route::get('productmodels/modeloptions',
        [
            BoatModelsController::class,
            'EditModelOptions'
        ])->name('productmodels.modeloptions')->middleware('permission:boat-model-options');

//for Posts as News

    Route::get('/posts', [App\Http\Controllers\PostController::class, 'index'])->name('posts.index');
    Route::get('posts/create', [App\Http\Controllers\PostController::class, 'create'])->name('posts.create');
    Route::post('post', [App\Http\Controllers\PostController::class, 'store']);
    Route::get('posts/{post}/edit', [App\Http\Controllers\PostController::class, 'edit']);
    Route::get('posts/{post}', [App\Http\Controllers\PostController::class, 'show']);
    Route::put('posts/{post}', [App\Http\Controllers\PostController::class, 'update']);
    Route::delete('posts/{post}', [App\Http\Controllers\PostController::class, 'destroy']);
    Route::get('/news', [App\Http\Controllers\PostController::class, 'news'])->name('posts.news');
    Route::post('ckeditor/upload',
        [App\Http\Controllers\PostController::class, 'upload'])->name('ckeditor.image-upload');
    Route::get('notification-user/{id}', [App\Http\Controllers\PostController::class, 'viewUserNews']);
    Route::get('notification-admin/{id}', [App\Http\Controllers\PostController::class, 'viewAdminNews']);

    Route::resource('statuses', StatusController::class);

    Route::get('usersupdatepercentage/UpdatePercent', [UserController::class, 'UpdateUserPercentage']);

    Route::post('/update-send-email-user', [UserController::class, 'updateEmailSendUser']);

    //For Email Templates

    // Route::get('/emailtemplates', [App\Http\Controllers\EmailTemplatesController::class, 'index'])->name('emailtemplates.index');
    //Route::post('emailtemplate', [EmailTemplatesController::class, 'store']);

    Route::post('/email-template/make-default',
        [EmailTemplatesController::class, 'MakeDefault'])->name('email-template.makedefault');
    Route::get('/images/{file}', [App\Http\Controllers\PostController::class, 'ShowImages']);


    Route::get('product-orders/priority',
        [BoatOrdersController::class, 'BoatPriority'])->name('product-orders.priority');

    Route::get('admindashboard/priority',
        [AdminDashboardController::class, 'BoatAdminPriority'])->name('admindashboard.priority');

    Route::post('/product-orders/prioritydata',
        [BoatOrdersController::class, 'BoatPriorityData'])->name('product-order.prioritydata');

    Route::post('admindashboard/prioritydata',
        [AdminDashboardController::class, 'BoatPriorityData'])->name('admindashboard.prioritydata');


    Route::post('/part-admin-dashboard/customsearch',
        [Parts\PartAdminDashboardController::class, 'Search'])->name('part-admin-dashboard.customsearch');
    Route::post('/partquote-admin-dashboard/customsearch',
        [Parts\PartQuoteAdminDashboardController::class, 'Search'])->name('partquote-admin-dashboard.customsearch');

    Route::post('/part-admin-dashboard/filtersearch',
        [Parts\PartAdminDashboardController::class, 'FilterSearch'])->name('part-admin-dashboard.filtersearch');

    Route::post('PartOrders/PartOrderDelete',
        [Parts\PartAdminDashboardController::class, 'DeleteOrder'])->name('part-admin-dashboard.deleteorderboats');

    Route::post('/add-parts-order/customsearch',
        [Parts\AddPartsOrder::class, 'Search'])->name('add-parts-order.customsearch');
    Route::post('/add-parts-quote/customsearch',
        [Parts\AddPartsQuote::class, 'Search'])->name('add-parts-quote.customsearch');

    Route::post('/add-parts-order/filtersearch',
        [Parts\AddPartsOrder::class, 'FilterSearch'])->name('add-parts-order.filtersearch');

    Route::post('/parts/add-shipping-cost',
        [Parts\AddPartsOrder::class, 'AddShippingCosts']);

    Route::post('/parts/delete-shipping-cost',
        [Parts\AddPartsOrder::class, 'DeleteShippingCost']);


    Route::post('product/fetch-part-years', [Parts\PartYearsController::class, 'fetchYears']);
    Route::post('PartYears/delete', [Parts\PartYearsController::class, 'PartYearsDelete']);
    Route::post('PartYears/edit', [Parts\PartYearsController::class, 'PartYearsEdit']);

    Route::post('Parts/fetchChild', [Parts\AddPartsOrder::class, 'FetchChild']);

    Route::post('Parts/fetchChildCatalog', [Parts\CatalogController::class, 'FetchChild']);

    Route::post('PartsAdmin/fetchChild', [Parts\PartAdminDashboardController::class, 'FetchChild']);
    Route::post('/product/fetch-models-parts-catalog', [Parts\CatalogController::class, 'fetchPartsModelsOptions']);
    Route::post('/product/fetch-models-parts-catalog-desc',
        [Parts\CatalogController::class, 'fetchPartsModelsOptionsDesc']);
    Route::get('/admin/email-logs', [
        App\Http\Controllers\HomeController::class,
        'adminEmailLogs'
    ])->name('emailLogs')->middleware('permission:log-activities');

    Route::post('PartsModelSpecs/edit', [Parts\CatalogController::class, 'PartsModelSpecsEdit']);

    Route::post('/parts/InsertNewModelOptions', [Parts\CatalogController::class, 'InsertNewModelOptions']);

    Route::post('PartsModelOptions/delete', [Parts\CatalogController::class, 'PartsModelOptionsDelete']);
    Route::post('PartsModelOptions/edit', [Parts\CatalogController::class, 'PartsModelOptionsEdit']);

    Route::post('BoatModels/UpdateModelOptionImageText', [BoatModelsController::class, 'UpdateModelOptionImageText']);

    Route::get('catalog/updatemodels', [Parts\CatalogController::class, 'UpdateModels'])->name('catalog.updatemodels');
    Route::get('catalog/updatemodeloptions',
        [Parts\CatalogController::class, 'UpdateModelOptions'])->name('catalog.updatemodeloptions');


    Route::get('catalog/partscatalog',
        [Parts\CatalogController::class, 'DealerPartsOptions'])->name('catalog.partscatalog');

    Route::post('catalog/search',
        [Parts\CatalogController::class, 'CatalogPartSearch'])->name('partsdescription.search');

    Route::post('catalog/dealersearch',
        [Parts\CatalogController::class, 'CatalogDealerPartSearch'])->name('partsdescriptioncatalog.search');

    Route::post('ParentChildDD/drop-down', [Parts\CatalogController::class, 'ParentChildDD']);
    Route::post('PartsPCRelation/parentchild', [Parts\CatalogController::class, 'PartsPCRelation']);

    Route::post('partssearch/search', [Parts\AddPartsOrder::class, 'CatalogPartSearch'])->name('partssearch.search');

    Route::post('partssearch/searchuser',
        [Parts\PartAdminDashboardController::class, 'CatalogPartSearch'])->name('partssearch.searchuser');

    Route::post('PartsModelSpecs/delete-specs', [Parts\CatalogController::class, 'PartsModelSpecsDelete']);

    Route::post('PartsModelSpecs/add-specs', [Parts\CatalogController::class, 'PartsModelSpecsAdd']);

    Route::post('PartsModelSpecs/existing-specs', [Parts\CatalogController::class, 'PartsModelSpecsMapout']);

    Route::post('PartsModelSpecs/add-specs-custom', [Parts\AddPartsOrder::class, 'PartsModelSpecsAddCustom']);

    Route::post('/parts/updateparts', [Parts\PartAdminDashboardController::class, 'PartsEditUpdate']);

    Route::post('product/GetImageProduct', [Parts\CatalogController::class, 'GetImageProduct']);
    Route::get('/partfile/download/{file}', [Parts\CatalogController::class, 'PartsImagedownload']);

    Route::post('warrantyapi/GetAttachments', [WarrantyClaimsAdminController::class, 'GetAttachments']);
    Route::post('/warrantyapi/edit-warranty-description',
        [WarrantyClaimsAdminController::class, 'EditWarrantyDescription']);
    Route::post('admindocument/GetAttachments', [AdminDashboardController::class, 'GetAttachments']);

    Route::get('/warrantyapi/downloadall/{file}', [WarrantyClaimsController::class, 'DownloadAll']);

    Route::post('warranty/grid-attachments', [WarrantyClaimsAdminController::class, 'GetAttachmentsGrid']);
    Route::post('part/grid-attachments', [Parts\PartAdminDashboardController::class, 'GetAttachmentsGrid']);

    Route::post('part/grid-attachments-dealer', [Parts\AddPartsOrder::class, 'GetAttachmentsGrid']);
    Route::post('warranty/grid-attachments-dealer', [WarrantyClaimsController::class, 'GetAttachmentsGrid']);
    Route::post('/part/edit-part-description', [Parts\PartAdminDashboardController::class, 'EditPartsDescription']);
    Route::post('/boat/edit-part-description', [AdminDashboardController::class, 'EditBoatMarketplaceDescription']);

    Route::post('/boat/edit-image-description', [AdminDashboardController::class, 'EditImageDescription']);

    Route::post('boat/grid-attachments', [AdminDashboardController::class, 'GetAttachmentsGrid']);

    Route::post('boat/grid-attachmentsimages', [AdminDashboardController::class, 'GetAttachmentsGridImages']);

    Route::post('boat/grid-attachmentsimagesdealer', [BoatOrdersController::class, 'GetAttachmentsGridImagesDealer']);

    Route::get('/Partapi/downloadall/{file}', [Parts\AddPartsOrder::class, 'DownloadAll']);
    Route::post('Partapi/GetAttachments', [Parts\PartAdminDashboardController::class, 'GetAttachments']);

    Route::get('catalog/parentchild', [Parts\CatalogController::class, 'ParentChild'])->name('catalog.parentchild');

    Route::get('/users/editprofile/{id}',
        [UserController::class, 'EditProfile'])->name('users.editprofile');
    Route::post('/users/update-profile',
        [UserController::class, 'UpdateProfile'])->name('users.update-profile');

    Route::post('/user/purchaseplan',
        [UserController::class, 'PurchasePlanForm'])->name('users.purchaseplan');

    Route::post('/users/update/purchaseplan/{id}',
        [UserController::class, 'PurchasePlanFormUpdate'])->name('users.update-purchaseplan');

    Route::post('/Shipping/add-new', [UserController::class, 'AddNewShipping']);

    Route::post('/Shipping/edit', [UserController::class, 'ShippingEdit']);

    Route::post('/Shipping/delete', [UserController::class, 'ShippingDelete']);
    Route::post('/Shipping/default', [UserController::class, 'ShippingDefault']);

    Route::post('/Users/fetchChildUsers', [UserController::class, 'FetchChildUsers']);

    Route::post('invoice/SummaryPartUpdate', [Parts\PartAdminDashboardController::class, 'SummaryUpdate']);
    Route::post('invoice/parttransactions', [Parts\PartAdminDashboardController::class, 'InvoiceTransactions']);

    Route::post('TransactionsPart/edit', [Parts\PartAdminDashboardController::class, 'EditInvoiceTransactions']);

    Route::post('product/PartRefundDD', [Parts\PartAdminDashboardController::class, 'RefundDD']);

    Route::post('invoice/PartRefund', [Parts\PartAdminDashboardController::class, 'AddRefundTrans']);

    Route::post('parttransactions/delete', [Parts\PartAdminDashboardController::class, 'TransactionDelete']);
    Route::post('parttransactions/refund', [Parts\PartAdminDashboardController::class, 'RefundDelete']);


    Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('DatabaseChanger');
    Route::get('/homeroot', [HomeController::class, 'indexhome'])->name('homeroot')->middleware('DatabaseChanger');
//Route::get('/admin/add_a_user', [AdminServicesController::class, 'viewUsers']);
    Route::get('/productmodels/importexcel', [BoatModelsController::class, 'ImportExcel']);

    Route::post('productmodels/GetModelsAttachment', [BoatModelsController::class, 'GetModelsAttachment']);
    Route::post('/productmodels/delete-attachment', [BoatModelsController::class, 'DeleteModelsAttachment']);
    Route::post('/productmodels/getAllSilder', [BoatModelsController::class, 'getAllSilder']);

    Route::post('productmodels/GetModelsAttachmentCategory',
        [BoatModelsController::class, 'GetModelsAttachmentCategory']);
    Route::post('/productmodels/delete-attachmentcategory',
        [BoatModelsController::class, 'DeleteModelsAttachmentCategory']);
    Route::post('/productmodels/getAllSilderCategory', [BoatModelsController::class, 'getAllSilderCategory']);

    Route::post('PartsModelSpecs/GetModelsAttachmentCategory',
        [Parts\CatalogController::class, 'GetAttachmentsModelsCategory']);
    Route::post('/parts/delete-attachmentimage', [Parts\CatalogController::class, 'DeleteModelsAttachment']);

    Route::post('/parts/update-qty', [Parts\CatalogController::class, 'updateQty'])->name('parts.updateQty');

    //Home Pages
    //Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/admin/logActivity', [
        App\Http\Controllers\HomeController::class,
        'logActivity'
    ])->name('logActivity')->middleware('permission:log-activities');
    Route::get('/admin/WarrantylogActivity', [
        App\Http\Controllers\HomeController::class,
        'WarrantylogActivity'
    ])->name('WarrantylogActivity')->middleware('permission:log-activities');
    Route::get('/admin/NewslogActivity', [
        App\Http\Controllers\HomeController::class,
        'NewslogActivity'
    ])->name('NewslogActivity')->middleware('permission:log-activities');;
    Route::get('/admin/PrioritylogActivity', [
        App\Http\Controllers\HomeController::class,
        'PrioritylogActivity'
    ])->name('PrioritylogActivity')->middleware('permission:log-activities');
    Route::get('/admin/OrderlogActivity',
        [
            App\Http\Controllers\HomeController::class,
            'OrderlogActivity'
        ])->name('OrderlogActivity')->middleware('permission:log-activities');

    Route::get('/admin/LibrarylogActivity',
        [
            App\Http\Controllers\HomeController::class,
            'LibrarylogActivity'
        ])->name('LibrarylogActivity')->middleware('permission:log-activities');

    //Route::post('geLibraryLogs',[App\Http\Controllers\HomeController::class, 'LibrarylogActivity'])->name('LibrarylogActivity');

    Route::get('/admin/customer-log',
        [HomeController::class, 'customerLogs'])->name('customerLogs')->middleware('permission:log-activities');
    Route::get('/admin/part-log', [
        HomeController::class,
        'partLogs'
    ])->name('permission:log-activities')->middleware('permission:log-activities');

    Route::post('/admin/customerLogs', [HomeController::class, 'getCustomerLogs'])->name('getCustomerLogs');
    Route::get('/admin/admin-general-logs',
        [HomeController::class, 'adminGeneralLogs'])->name('adminGeneralLogs')->middleware('permission:log-activities');
    Route::post('/admin/getAdminGeneralLogs',
        [HomeController::class, 'getAdminGeneralLogs'])->name('getAdminGeneralLogs');

    Route::get('/admin/admin-error-logs',
        [HomeController::class, 'adminErrorLogs'])->name('adminErrorLogs')->middleware('permission:log-activities');
    Route::post('/admin/getErrorLogs', [HomeController::class, 'getErrorLogs'])->name('getErrorLogs');

    Route::post('getOderLogs', [App\Http\Controllers\HomeController::class, 'getOderLogs'])->name('getOderLogs');

    Route::post('getActivityLogs',
        [App\Http\Controllers\HomeController::class, 'getActivityLogs'])->name('getActivityLogs');

    Route::post('getWarrantyLogs',
        [App\Http\Controllers\HomeController::class, 'getWarrantyLogs'])->name('getWarrantyLogs');
    Route::post('getNewsLogs', [App\Http\Controllers\HomeController::class, 'getNewsLogs'])->name('getNewsLogs');
    Route::post('gePriorityLogs',
        [App\Http\Controllers\HomeController::class, 'gePriorityLogs'])->name('gePriorityLogs');

    Route::post('geLibraryLogs', [App\Http\Controllers\HomeController::class, 'geLibraryLogs'])->name('geLibraryLogs');
    Route::post('getPostLogs', [App\Http\Controllers\HomeController::class, 'getPartLogs'])->name('getPartLogs');

    Route::get('/admin/all-logs', [
        App\Http\Controllers\HomeController::class,
        'allLogs'
    ])->name('allLogs')->middleware('permission:log-activities');
    Route::post('/admin/getAllLogs', [App\Http\Controllers\HomeController::class, 'getAllLogs'])->name('getAllLogs');

    Route::get('/admin/part-logs',
        [
            App\Http\Controllers\HomeController::class,
            'partLogs'
        ])->name('partLogs')->middleware('permission:log-activities');


    Route::get('admindashboard/{id}/print', [AdminDashboardController::class, 'print'])->name('admindashboard.print');
    Route::get('admindashboard/{id}/pdf', [AdminDashboardController::class, 'pdf'])->name('admindashboard.pdf');

    Route::get('part-admin-dashboard/{id}/print',
        [Parts\PartAdminDashboardController::class, 'print'])->name('part-admin-dashboard.print');
    Route::get('part-admin-dashboard/{id}/pdf',
        [Parts\PartAdminDashboardController::class, 'pdf'])->name('part-admin-dashboard.pdf');

    Route::get('partquote-admin-dashboard/{id}/print',
        [Parts\PartQuoteAdminDashboardController::class, 'print'])->name('partquote-admin-dashboard.print');
    Route::get('partquote-admin-dashboard/{id}/pdf',
        [Parts\PartQuoteAdminDashboardController::class, 'pdf'])->name('partquote-admin-dashboard.pdf');

    Route::get('add-parts-order/{id}/print', [Parts\AddPartsOrder::class, 'print'])->name('add-parts-order.print');
    Route::get('add-parts-quote/{id}/print', [Parts\AddPartsQuote::class, 'print'])->name('add-parts-quote.print');
    Route::get('add-parts-order/{id}/pdf', [Parts\AddPartsOrder::class, 'pdf'])->name('add-parts-order.pdf');
    Route::get('add-parts-quote/{id}/pdf', [Parts\AddPartsQuote::class, 'pdf'])->name('add-parts-quote.pdf');

    Route::get('admindashboard/{id}/invoicepdf',
        [AdminDashboardController::class, 'invoicepdf'])->name('admindashboard.invoicepdf');

    Route::get('part-admin-dashboard/{id}/invoicepdf',
        [Parts\PartAdminDashboardController::class, 'invoicepdf'])->name('part-admin-dashboard.invoicepdf');

    Route::get('product-orders/{id}/print', [BoatOrdersController::class, 'print'])->name('product-orders.print');
    Route::get('product-orders/{id}/pdf', [BoatOrdersController::class, 'pdf'])->name('product-orders.pdf');

    Route::get('marketplace/{id}/pdf', [MarketPlace::class, 'pdf'])->name('marketplace.pdf');


    Route::get('product-orders/{id}/invoicepdf',
        [BoatOrdersController::class, 'invoicepdf'])->name('product-orders.invoicepdf');
    Route::post('product-order/customer/{id}', [BoatOrdersController::class, 'customerUpdateForm']);
    Route::post('admindashboard/received/{id}', [AdminDashboardController::class, 'customerReceivedForm']);

    Route::get('admin/user/switch/start/{id}', [UserController::class, 'user_switch_start']);
    Route::get('admin/user/switch/stop', [UserController::class, 'user_switch_stop']);
    Route::post('/product/users/editprofile/receive-email-notifications',
        [UserController::class, 'receiveEmailNotification']);
    Route::post('/product/users/editprofile/receive-orders',
        [UserController::class, 'receiveOrders'])->name('users.receive-orders');

    Route::post('product/view-product-model', [BoatModelsController::class, 'viewBoatModelParent']);
    Route::post('product/view-product-model-children', [BoatModelsController::class, 'viewBoatModelParentChildren']);
    Route::post('product/flag-product-model-children', [BoatModelsController::class, 'flagBoatModeParentChildren']);
    Route::post('product/flag-product-model', [BoatModelsController::class, 'flagBoatModelParent']);

    Route::post('product/view-product-child-models-options',
        [BoatChildModelsOptionsController::class, 'viewBoatChildModelsOptions']);
    Route::post('product/flag-product-child-models-options',
        [BoatChildModelsOptionsController::class, 'flagBoatChildModelsOptions']);
    Route::post('product/view-product-child-models-options-specification',
        [BoatChildModelsOptionsController::class, 'viewBoatChildModelsOptionsSpecification']);
    Route::post('product/flag-product-child-models-options-specification',
        [BoatChildModelsOptionsController::class, 'flagBoatChildModelsOptionsSpecification']);

//For Switch Account on Admin Area Menu
    Route::post('/product/user/switch-account', [UserController::class, 'switchAccount']);
//For Search Functionality

    Route::post('/search/serachall', [HomeController::class, 'SearchParas'])->name('SearchParas');

    Route::post('/search/serachhistory', [HomeController::class, 'SearchHistory'])->name('SearchHistory');
    Route::post('/search/getserachhistory', [HomeController::class, 'GetSearchHistory'])->name('GetSearchHistory');


    Route::get('/header/edit', [HeaderSettingsController::class, 'edit'])->name('header.edit');
    Route::post('/header/update', [HeaderSettingsController::class, 'update'])->name('header.update');
});

Route::group(['middleware' => ['web', 'auth', 'DatabaseChanger']], function () {

    Route::resource('fields', FieldController::class);

    Route::post(
        'agreement-forms/{agreementForm}/toggle-field',
        [AgreementFormController::class, 'toggleField']
    )->name('agreement_forms.toggleField');
    Route::post(
        'agreement-forms/{agreementForm}/fields/bulk',
        [AgreementFormController::class, 'bulkAssignFields']
    )->name('agreement_forms.bulkAssignFields');

    Route::get(
        '/agreement-forms/{id}/fields',
        [AgreementFormController::class, 'getAssignedFields']
    );


    Route::resource('users', UserController::class);
    Route::resource('colorcode', ColorCodeController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('dropdown', DropdownController::class);
    Route::resource('products', BoatModuleController::class);
    Route::resource('productyears', BoatYearsController::class);
    Route::resource('productmodels', BoatModelsController::class);
    Route::resource('productchildmodels', BoatChildModelsOptionsController::class);
    Route::resource('product-orders', BoatOrdersController::class);
    Route::resource('admindashboard', AdminDashboardController::class);
    Route::resource('customer', CustomerController::class);
    Route::resource('library', LibrariesController::class);
    Route::resource('accounts', BankaccountsController::class);
    Route::resource('warrantyclaims', \App\Http\Controllers\WarrantyClaimsController::class);
    Route::resource('warrantyclaimsadmin', \App\Http\Controllers\WarrantyClaimsAdminController::class);

    Route::resource('warrantylabor', \App\Http\Controllers\WarrantyLabor::class);
    Route::resource('agreement_forms', AgreementFormController::class);
    Route::resource('boat-order-agreement', BoatOrderAgreementController::class);
    Route::get('/export-credits-transactions-pdf',
        [UserController::class, 'exportPDF'])->name('users.credits.transactions.pdf');

    Route::prefix('boat-order-agreement')->group(function () {
        Route::get('/', [BoatOrderAgreementController::class, 'index'])->name('boat_order_agreement.index');

        Route::get('create', [BoatOrderAgreementController::class, 'create'])->name('boat_order_agreement.create');
        Route::post('store', [BoatOrderAgreementController::class, 'store'])->name('boat_order_agreement.store');
        //  Route::get('get-users', [BoatOrderAgreementController::class, 'getUsers'])->name('boat_order_agreement.getUsers');
        Route::get('edit/{id}', [BoatOrderAgreementController::class, 'edit'])->name('boat_order_agreement.edit');
        Route::put('update/{id}', [BoatOrderAgreementController::class, 'update'])->name('boat_order_agreement.update');
        Route::delete('/destroy/{id}',
            [BoatOrderAgreementController::class, 'destroy'])->name('boat_order_agreement.destroy');
        Route::get('/agreement/html/{id}', [BoatOrderAgreementController::class, 'getHtml']);

        Route::get('/agreement/preview/{id}',
            [BoatOrderAgreementController::class, 'preview'])->name('boat_order_agreement.preview');
        Route::get('/agreement/download/{id}',
            [BoatOrderAgreementController::class, 'download'])->name('boat_order_agreement.download');


    });
    Route::post('/agreement_forms/{id}/restore', [AgreementFormController::class, 'restore'])
         ->name('agreement_forms.restore');


    Route::get('boat-order-agreement/get-users/type', [BoatOrderAgreementController::class, 'getUsers'])
         ->name('boat_order_agreement.getUsers');


    Route::resource('brandings', \App\Http\Controllers\BrandingController::class);
    Route::post('/brandings/{branding}/copy',
        [\App\Http\Controllers\BrandingController::class, 'copy'])->name('brandings.copy');
    Route::get('/branding/copy-from-boat/{id}', [\App\Http\Controllers\BrandingController::class, 'copyFromBoat']);
    Route::get('/branding/copy-from-part/{id}', [\App\Http\Controllers\BrandingController::class, 'copyFromPart']);


    Route::get('/product/columndefault', [BoatModuleController::class, 'ColumnDefault'])->name('columns.hidden');
    Route::post('/columns/save-defaults', [BoatModuleController::class, 'saveDefaults'])->name('columns.saveDefaults');


    Route::resource('leads', LeadController::class);

    Route::post('/warrantylabor/fetch-warranty-labor-group', [WarrantyLabor::class, 'fetchWarrantyGroup']);
    Route::post('WarrantyGroup/edit', [WarrantyLabor::class, 'WarrantyGroupEdit']);

    Route::post('/labor/WarrantyNewLabor', [WarrantyLabor::class, 'WarrantyNewLabor']);
    Route::post('WarrantyGroupDelete/delete', [WarrantyLabor::class, 'WarrantyGroupDelete']);
    Route::get('labor/updatelaboroptions',
        [WarrantyLabor::class, 'UpdateLaborOptions'])->name('warrantylabor.updatelaboroptions');

    Route::post('/labor/fetch-warranty-labor', [WarrantyLabor::class, 'FetchWarrantGroups']);

    Route::post('warranty/laborsearch', [WarrantyLabor::class, 'WarrantyLaborSearch'])->name('warrantylabor.search');
    Route::post('WarrantyLabor/add-laboroption', [WarrantyLabor::class, 'WarrantyLaborOptions']);
    Route::post('WarrantyLaborOption/edit', [WarrantyLabor::class, 'WarrantyLaborOptionEdit']);

    Route::post('WarrantyLaborOption/delete-options', [WarrantyLabor::class, 'WarrantyLaborOptionDelete']);

    Route::resource('email-templates', EmailTemplatesController::class);
    Route::resource('freight', \App\Http\Controllers\FreightController::class);
    Route::post('/warrantyclaims/warranty-post', [WarrantyClaimsController::class, 'storeWarrantyClaims']);

// Quick Create
    Route::get('/warranty/quick', [WarrantyClaimsController::class, 'quick'])
         ->name('warrantyclaims.quick');

// Quick Edit
    Route::get('/warrantyclaims/{id}/quick', [WarrantyClaimsController::class, 'quickEdit'])
         ->name('warrantyclaims.quick.edit');


    Route::get('/warrantyclaims/{id}/quick-parts',
        [WarrantyClaimsController::class, 'quickParts']
    );
    Route::get(
        '/warrantyclaims/{id}/quick-labor',
        [WarrantyClaimsController::class, 'quickLabor']
    );

    Route::get(
        '/warrantyclaims/{id}/quick-attachments',
        [WarrantyClaimsController::class, 'quickAttachments']
    );


    Route::get(
        '/warrantyclaims/{id}/quick-notes',
        [WarrantyClaimsController::class, 'quickNotes']
    );

    Route::get(
        '/warrantyclaims/{id}/quick-review',
        [WarrantyClaimsController::class, 'quickReview']
    );


    // Quick Create Parts
    Route::get('/add-parts-order/quick', [Parts\AddPartsOrder::class, 'quick'])
         ->name('add-parts-order.quick');

    Route::post(
        '/add-parts-order/quick-draft-order',
        [Parts\AddPartsOrder::class, 'apiCreateQuickDraft']
    );

    Route::get('/add-parts-order/{id}/quick-parts',
        [Parts\AddPartsOrder::class, 'quickParts']
    );

    Route::get(
        '/add-parts-order/{id}/quick-attachments',
        [Parts\AddPartsOrder::class, 'quickAttachments']
    );

    Route::get(
        '/add-parts-order/{id}/quick-notes',
        [Parts\AddPartsOrder::class, 'quickNotes']
    );

    Route::get(
        '/add-parts-order/{id}/quick-review',
        [Parts\AddPartsOrder::class, 'quickReview']
    );


    Route::post('/warrantyclaimsadmin/warranty-post', [WarrantyClaimsAdminController::class, 'storeWarrantyClaims']);
    Route::post('/warranty/custom-labor/store',
        [WarrantyClaimsAdminController::class, 'storeCustomlabor'])->name('warranty.custom_labor.store');
    Route::post('/warranty/custom-labor/delete/{id}', [WarrantyClaimsAdminController::class, 'deleteCustomLabor'])
         ->name('warranty.custom_labor.delete');


    Route::get('/warranty/custom-labor/edit/{id}', [WarrantyClaimsAdminController::class, 'editCustomLabor']);
    Route::post('/warranty/custom-labor/update/{id}', [WarrantyClaimsAdminController::class, 'updateCustomLabor']);

    Route::post('/Customer/CustomerDelete', [CustomerController::class, 'DeleteCustomer']);
    Route::post('/Customer/DealerCustomerDelete', [CustomerController::class, 'DeleteDealerCustomer']);

    Route::post('/Prospect/ProspectDelete', [CrmProspect::class, 'ProspectDelete']);

    Route::post('admindashboard/{id}/tvc', [AdminDashboardController::class, 'tvc'])->name('admindashboard.tvc');

    Route::post('admindashboard/{id}/admininvoice',
        [AdminDashboardController::class, 'admininvoice'])->name('admindashboard.admininvoice');

    Route::post('/admininvoice/delete-admininvoice', [AdminDashboardController::class, 'DeleteAttachmentInvoice']);
    Route::post('admininvoice/GetInvoiceAttachments', [AdminDashboardController::class, 'GetInvoiceAttachments']);

    Route::post('admininvoice/editInvoiceItem', [AdminDashboardController::class, 'editInvoiceItem']);

    Route::post('/Prospect/CustomerDelete', [CrmProspect::class, 'DeleteCustomer']);
    Route::post('/Prospect/tranferto-customer', [CrmProspect::class, 'TransfertoCustomer']);
    Route::post('Customer/MoveToCRM', [CustomerController::class, 'MoveToCRM']);
    Route::post('Customer/RemoveFromCRM', [CustomerController::class, 'RemoveFromCRM']);


    Route::post('admindashboard/{id}/adminarea',
        [AdminDashboardController::class, 'adminarea'])->name('admindashboard.adminarea');
    Route::get('admindashboard/{type}/{id}/delete',
        [AdminDashboardController::class, 'delete'])->name('admindashboard.delete');
    Route::get('admindashboard/{id}/delOther',
        [AdminDashboardController::class, 'delOther'])->name('admindashboard.delOther');
    Route::get('admindashboard/{id}/delImages', [AdminDashboardController::class, 'delImages']);
    Route::get('/file/download/{file}', [AdminDashboardController::class, 'download']);
    Route::post('admindashboard/{id}/access',
        [AdminDashboardController::class, 'access'])->name('admindashboard.access');
    Route::get('/product/download/{boat}',
        [BoatOrdersController::class, 'downloadBoat'])->name('product-orders.downloadBoat');


    //Billing

    Route::resource('billing', BillingController::class);

    //Route::get('billing-transactions', [BillingController::class, 'transactions'])->name('billing.transactions');
    Route::get('billing-product-transactions',
        [BillingController::class, 'Boattransactions'])->name('billing.producttransactions');
    Route::get('billing-part-transactions',
        [BillingController::class, 'Parttransactions'])->name('billing.parttransactions');
    Route::get('billing-invoices', [BillingController::class, 'invoices'])->name('billing.invoices');
    //Route::post('getallTransactions',[BillingController::class, 'getallTransactions'])->name('getallTransactions');

    Route::post('getallBoatTransactions',
        [BillingController::class, 'getallBoatTransactions'])->name('getallBoatTransactions');
    Route::post('getallPartTransactions',
        [BillingController::class, 'getallPartTransactions'])->name('getallPartTransactions');

    Route::post('getallInvoices', [BillingController::class, 'getallInvoices'])->name('getallInvoices');

    Route::get('/part-years-models', function (\Illuminate\Http\Request $request) {
        $part_desc_id = $request->part_desc_id;
        $manufacturer_id = $request->manufacturer_id;

        $years = DB::table('part_years')
                   ->where('manufacture_id', $manufacturer_id)
                   ->whereExists(function ($q) use ($part_desc_id, $manufacturer_id) {
                       $q->select(DB::raw(1))
                         ->from('part_manu_year_cat_desc_relation')
                         ->whereColumn('part_years.id', 'year_id')
                         ->where('part_desc_id', $part_desc_id)
                         ->where('manufacture_id', $manufacturer_id);
                   })
                   ->get();

        foreach ($years as $year) {
            $year->models = DB::table('part_models')
                              ->where('year_id', $year->id)
                              ->whereExists(function ($q) use ($part_desc_id, $manufacturer_id) {
                                  $q->select(DB::raw(1))
                                    ->from('part_manu_year_cat_desc_relation')
                                    ->whereColumn('part_models.id', 'model_id')
                                    ->where('part_desc_id', $part_desc_id)
                                    ->where('manufacture_id', $manufacturer_id);
                              })
                              ->get();
        }

        return view('parts.part-modal-content', compact('years', 'part_desc_id', 'manufacturer_id'))->render();
    });


    Route::post('/remove-part-from-year', function (\Illuminate\Http\Request $request) {
        DB::table('part_manu_year_cat_desc_relation')
          ->where('year_id', $request->year_id)
          ->where('part_desc_id', $request->part_desc_id)
          ->where('manufacture_id', $request->manufacturer_id)
          ->delete();

        return response()->json(['success' => true]);
    });

    Route::post('/remove-part-from-model', function (\Illuminate\Http\Request $request) {
        DB::table('part_manu_year_cat_desc_relation')
          ->where('model_id', $request->model_id)
          ->where('part_desc_id', $request->part_desc_id)
          ->where('manufacture_id', $request->manufacturer_id)
          ->delete();

        return response()->json(['success' => true]);
    });


    Route::post('/set-tab-session', function (\Illuminate\Http\Request $request) {
        $group = $request->input('group'); // e.g., "tab", "subtab_profile"
        $tabId = $request->input('tab');

        if ($group && $tabId) {
            session([$group => $tabId]);

            return response()->json(['status' => 'stored']);
        }

        return response()->json(['status' => 'error'], 400);
    });
    Route::post('/help/ask', [HelpController::class, 'ask']);

    //Userguide

    // Route::resource('userguide', CategoryController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('article', ArticleController::class);
    Route::post('Show/Article', [CategoryController::class, 'getArticle']);
    Route::get('userguide/category-tree-view', [CategoryController::class, 'manageCategory'])->name('articlestree');
    Route::get('userguide', [CategoryController::class, 'TreeCategory'])->name('userguide');
    Route::post('userguide/add-category', [CategoryController::class, 'addCategory'])->name('add.category');

    Route::post('userguide/save-nested-categories',
        [CategoryController::class, 'SaveNested'])->name('userguide.save-nested-categories');

    Route::get('/export-article/{article_id}', [CategoryController::class, 'exportPdf']);

    Route::get('/parts/unique-locations', [Parts\CatalogController::class, 'getUniqueLocations']);

    Route::post('article/archive', [ArticleController::class, 'ArchiveArticle'])->name('article.archive');

    Route::post('articles/allarticles',
        [ArticleController::class, 'ArticlesSortData'])->name('articles.allarticles');

    Route::post('article/sortdata', [ArticleController::class, 'ArticleSort'])->name('article.sortdata');

    //Parts
    Route::resource('manufacturer', Parts\ManufacturerController::class);
    Route::resource('catalog', Parts\CatalogController::class);
    Route::resource('add-parts-order', Parts\AddPartsOrder::class);
    Route::resource('partyears', Parts\PartYearsController::class);
    Route::resource('part-admin-dashboard', Parts\PartAdminDashboardController::class);

    Route::resource('add-parts-quote', Parts\AddPartsQuote::class);
    Route::resource('partquote-admin-dashboard', Parts\PartQuoteAdminDashboardController::class);

    Route::get('library/tree/view', [LibrariesController::class, 'treeview'])->name('library.view');

    Route::get('library/treegrid/tree', [LibrariesController::class, 'treegrid'])->name('library.treegridview');
    Route::post('library/treegrid/scan', [LibrariesController::class, 'treegridscan'])->name('library.treegridscan');;

    Route::get('library/tree/getFilePaths', [LibrariesController::class, 'getFilePaths'])->name('library.getFilePaths');
    Route::get('library/tree/UpdateTabledocuments',
        [LibrariesController::class, 'UpdateTabledocuments'])->name('library.UpdateTabledocuments');
    Route::post('library/tree/MoveFiles', [LibrariesController::class, 'MoveFiles'])->name('library.movefiles');
    Route::post('library/tree/DeleteFiles', [LibrariesController::class, 'DeleteFiles'])->name('library.deletefiles');
    Route::post('library/tree/GetFiles', [LibrariesController::class, 'GetFiles'])->name('library.getfiles');
    Route::post('library/tree/ShowFiles', [LibrariesController::class, 'ShowFiles'])->name('library.showfiles');
    Route::post('library/tree/CreateFolders',
        [LibrariesController::class, 'CreateFolders'])->name('library.CreateFolders');
    Route::post('Tree/Search', [LibrariesController::class, 'SearchTree'])->name('library.SearchTree');

    Route::post('library/tree/UploadFiles', [LibrariesController::class, 'UploadFiles'])->name('library.UploadFiles');
    Route::get('/treefile/download/{file}', [LibrariesController::class, 'Documentsdownload']);

    //API Parts
    Route::post('/parts/part-search', [Parts\AddPartsOrder::class, 'apiSearchParts']);
    Route::post('/parts/search-product-parts', [Parts\AddPartsOrder::class, 'apiSearchProductParts']);
    Route::post('/parts/supersedcheck', [Parts\AddPartsOrder::class, 'SupersedCheck']);
    Route::post('/product/part-search-nohullid', [Parts\AddPartsOrder::class, 'apiSearchPartsNohullid']);
    Route::post('/parts/hull-search', [Parts\AddPartsOrder::class, 'apiHullSearch']);
    Route::post('/parts/hull-searchadmin', [Parts\PartAdminDashboardController::class, 'apiHullSearchAdmin']);
    Route::post('/parts/fetch-part-years', [Parts\AddPartsOrder::class, 'FetchPartYears']);
    Route::post('/parts/fetch-models-parts', [Parts\AddPartsOrder::class, 'FetchPartModels']);
    Route::get('/parts/update-table/{part}/{manufacturer}', [Parts\AddPartsOrder::class, 'apiUpdateTable']);
    Route::post('/parts/api-edit-update-table/{id}', [Parts\AddPartsOrder::class, 'apiEditUpdateTable']);
    Route::post('/product/new-order-table', [Parts\AddPartsOrder::class, 'apiSaveForLater']);
    Route::post('/product/save-order-table', [Parts\AddPartsOrder::class, 'apiSave']);
    Route::post('/product/part-hull-id', [Parts\AddPartsOrder::class, 'apiHullId']);
    Route::post('/parts/edit-save-submit/{id}', [Parts\AddPartsOrder::class, 'apiEditSaveSubmit']);


    Route::post('/product/part-search-nohullid-admin', [Parts\AddPartsOrder::class, 'apiSearchPartsNohullidAdmin']);
    Route::post('/parts/part-search-admin', [Parts\AddPartsOrder::class, 'apiSearchPartsAdmin']);
    Route::post('/product/new-quote-table', [Parts\AddPartsQuote::class, 'apiSaveForLater']);
    Route::post('/product/save-quote-table', [Parts\AddPartsQuote::class, 'apiSave']);

    Route::get('/parts/update-table-admin/{part}/{manufacturer}/{dealer_id}',
        [Parts\PartAdminDashboardController::class, 'apiUpdateTable']);
    Route::post('/product/new-order-table-admin', [Parts\PartAdminDashboardController::class, 'apiSaveForLater']);
    Route::post('/product/save-order-table-admin', [Parts\PartAdminDashboardController::class, 'apiSave']);
    Route::post('/product/new-order-table-admin-quote',
        [Parts\PartQuoteAdminDashboardController::class, 'apiSaveForLater']);
    Route::post('/product/save-order-table-admin-quote', [Parts\PartQuoteAdminDashboardController::class, 'apiSave']);
    Route::post('/parts/fetch-billing-shipping',
        [Parts\PartQuoteAdminDashboardController::class, 'FetchBillingShipping']);

    Route::post('/partsadmin/delete-parts', [Parts\PartAdminDashboardController::class, 'DeleteOrderParts']);

    Route::post('/product/edit-submit/{id}', [Parts\AddPartsOrder::class, 'apiEditSubmit']);
    Route::post('/product/update-dealer-order-for-submitted-part',
        [Parts\AddPartsOrder::class, 'updateDealerOrderForSubmittedPart']);

    Route::get('/product/change-shipping-address/{id}', [Parts\AddPartsOrder::class, 'apiChangeShippingAddress']);

    Route::post('/product/change-shipping-address-admin/{id}',
        [Parts\PartQuoteAdminDashboardController::class, 'ChangeShippingAddressAdmin']);

    //Delete
    Route::get('/add-parts-order/{id}/delete', [Parts\AddPartsOrder::class, 'delete']);

    //View Model
    Route::resource('view-model', ViewModelController::class);
    Route::get('/view-model/print/{id}', [ViewModelController::class, 'print']);

    Route::post('product/view-model/fetch-years', [ViewModelController::class, 'fetchYears']);
    Route::post('product/view-model/fetch-models', [ViewModelController::class, 'fetchModels']);
    Route::post('/product/view-model/fetch-model-option', [ViewModelController::class, 'fetchModelsOptions']);
    Route::post('/product/view-model/fetch-base-price', [ViewModelController::class, 'fetchBasePrice']);
    Route::post('/product/view-model/fetch-for-trailer', [ViewModelController::class, 'fetchForTrailer']);
    Route::post('/product/view-model/fetch-price-model', [ViewModelController::class, 'fetchPriceModel']);
    //Admin model
    Route::resource('admin-view-model', AdminViewModelController::class);
    Route::get('/admin-price-list/print/{id}', [AdminViewModelController::class, 'print']);
    Route::post('/product/admin-view-fetch-years', [AdminViewModelController::class, 'fetchYears']);
    Route::post('/product/admin-view-models', [AdminViewModelController::class, 'fetchModels']);
    Route::post('/product/admin-view-fetch-base-price', [AdminViewModelController::class, 'fetchBasePrice']);
    Route::post('/product/admin-view-fetch-models-option', [AdminViewModelController::class, 'fetchModelsOptions']);
    Route::post('/product/admin-view-fetch-model-trailer', [AdminViewModelController::class, 'fetchModelTrailer']);


    Route::post('/product/admin-view-fetch-models-optionnew',
        [AdminViewModelController::class, 'fetchModelsOptionsAdminView']);
    //Email Preferences
    Route::resource('email-preferences', EmailPreferences::class);
    Route::post('/product/email-preferences/receive-order', [EmailPreferences::class, 'receiveOrder']);

    Route::post('/save-column-preferences', [AdminDashboardController::class, 'storeColums']);
    Route::post('/reset-column-preferences', [AdminDashboardController::class, 'resetColumns']);
    Route::post('/reset-column-width', [AdminDashboardController::class, 'resetColumnsWidth']);
    Route::get('/get-column-preferences',
        [AdminDashboardController::class, 'getColumnPreferences'])->name('column.preferences.get');


    Route::post('/save-column-widths', [AdminDashboardController::class, 'saveColumnWidths']);
    Route::get('/get-column-widths', [AdminDashboardController::class, 'getColumnWidths']);


    //End
    //Invoice Items
    Route::post('invoice/invoice-items', [AdminDashboardController::class, 'invoiceItems']);
    Route::post('invoice/remove-items', [AdminDashboardController::class, 'removeInvoiceItems']);
    //End

    Route::post('/parts/update-discount', [Parts\PartAdminDashboardController::class, 'updateDiscount'])
         ->name('parts.updateDiscount');
    //Post Controller new category
    Route::get('/posts/new-category/index',
        [App\Http\Controllers\PostController::class, 'indexCategory'])->name('posts.indexCategory');
    Route::get('/posts/new-category/create',
        [App\Http\Controllers\PostController::class, 'createCategory'])->name('posts.createCategory');
    Route::post('/posts/new-category/post',
        [App\Http\Controllers\PostController::class, 'postCategory'])->name('posts.postCategory');;
    Route::get('/posts/new-category/{id}/edit',
        [App\Http\Controllers\PostController::class, 'editCategory'])->name('posts.editCategory');
    Route::put('/posts/new-category/update/{id}',
        [App\Http\Controllers\PostController::class, 'updateCategory'])->name('posts.updateCategory');
    Route::get('/posts/new-category/destroy-news/{id}',
        [App\Http\Controllers\PostController::class, 'destroyCategory'])->name('posts.destroyCategory');

    //API
    Route::get('/product/news-sub-categories/{id}',
        [App\Http\Controllers\PostController::class, 'newsSubCategories'])->name('posts.newsSubCategories');
    //

    Route::post('/parts/api-edit-update-table/{id}/{userid}',
        [Parts\PartAdminDashboardController::class, 'apiEditUpdateTable']);

    //Admin
    Route::post('/product/change-shipping-address/{id}',
        [Parts\PartAdminDashboardController::class, 'apiAdminChangeShippingAddress']);
    //End admin

    //End Parts
    //NotificationMessageCenter
    Route::resource('brief', NotificationAdminController::class);
    Route::post('/notify/notification-message-center/count',
        [App\Http\Controllers\NotificationAdminController::class, 'getCount']);
    Route::delete('/notify/notification-message-center/delete',
        [App\Http\Controllers\NotificationAdminController::class, 'deleteCount']);
    Route::get('/notify/notification-message-center/more-menu-center',
        [App\Http\Controllers\NotificationAdminController::class, 'menuCenter']);
    Route::post('/notify/notification-message-center/read/{id}',
        [App\Http\Controllers\NotificationAdminController::class, 'read']);
    Route::post('/notify/notification-message-center/unread/{id}',
        [App\Http\Controllers\NotificationAdminController::class, 'unread']);
    Route::post('/notify/notification-message-center/checked',
        [App\Http\Controllers\NotificationAdminController::class, 'checked']);

    Route::get('brief-user',
        [App\Http\Controllers\NotificationAdminController::class, 'notificationUser'])->name('brief-user');
    Route::post('/notify/notification-message-center/readUser/{id}',
        [App\Http\Controllers\NotificationAdminController::class, 'readUser']);
    Route::post('/notify/notification-message-center/unreadUser/{id}',
        [App\Http\Controllers\NotificationAdminController::class, 'unreadUser']);
    Route::post('/notify/notification-message-center/clickUpdate/{id}',
        [App\Http\Controllers\NotificationAdminController::class, 'clickUpdate']);
    Route::post('/notify/notification-message-center/clickUpdateAdmin/{id}',
        [App\Http\Controllers\NotificationAdminController::class, 'clickUpdateAdmin']);
    //End
    Route::post('/notify/get-hullplan-help', [PostController::class, 'getHullPlanHelpMenu']);
    Route::get('/posts/hullplan/{id}', [PostController::class, 'getHullPlanDetails']);
    Route::get('/hullplan/help', [PostController::class, 'getHullPlanNews'])->name('posts.getHullPlanNews');
    //Route::post('/view-all-posts', [PostController::class, 'viewAllPosts'])->name('viewAllPosts');

    Route::resource('marketplace', MarketPlace::class);

    Route::resource('marketplaceadmin', MarketPlaceAdmin::class);

    Route::resource('prospectivedealer', ProspectiveDealersController::class);

    Route::post('/product/product-orders/update-miscellaneous-items',
        [BoatOrdersController::class, 'miscellaneousItems']);

    Route::post('/product/product-quote/update-miscellaneous-items',
        [BoatOrdersController::class, 'miscellaneousItemsQuote']);

    Route::post('/product/admindashboard/restore-orders', [AdminDashboardController::class, 'restoreOrders']);
    Route::post('/product/admindashboard/permanent-delete', [AdminDashboardController::class, 'permanentDelete']);

    Route::post('/prospect/restore-prospects', [CrmProspect::class, 'restoreCustomProspects']);
    Route::post('/crm/restore-prospects', [CrmProspect::class, 'restoreCrmProspects']);
    Route::get('/crm/nextapproach', [CrmProspect::class, 'updatenextapproachdate']);
    Route::post('/product/admindashboard/restore-quotes', [AdminDashboardController::class, 'restoreQuotes']);

    Route::get('product/admindashboard/indexcopy', [AdminDashboardController::class, 'IndexCopy']);
    Route::get('product/product-orders/indexcopy', [BoatOrdersController::class, 'IndexCopy']);
    Route::post('/update-share-invoice/{id}', [AdminDashboardController::class, 'updateShareInvoice']);


    Route::post('/customer/restore-customer', [CustomerController::class, 'restoreCustomer']);

    Route::post('/product/part-admin-dashboard/restore-orders',
        [Parts\PartAdminDashboardController::class, 'restoreOrders']);
    Route::post('/product/part-admin-dashboard/permanent-delete',
        [Parts\PartAdminDashboardController::class, 'permanentDelete']);

    Route::post('/product/warranty-dashboard/restore-orders', [WarrantyClaimsAdminController::class, 'restoreOrders']);
    Route::post('/product/warranty-dashboard/permanent-delete',
        [WarrantyClaimsAdminController::class, 'permanentDelete']);


    Route::resource('prospect', App\Http\Controllers\CRM\CrmProspect::class);

    Route::resource('xeroapi', XeroController::class);
    Route::get('/xero/authorizexero', [XeroController::class, 'authorizexero']);
    Route::get('/xero/callback', [XeroController::class, 'callback']);
    Route::get('/xero/refreshtokens', [XeroController::class, 'refreshtokens']);
    Route::post('/xero/invoicesendtoxero', [XeroController::class, 'invoicesendtoxero']);
    Route::get('/xero/TransactionsXero', [XeroController::class, 'XeroTransactions']);
    Route::post('/xero/checkrefreshtokens', [XeroController::class, 'CheckAcitverefreshtokens']);

    Route::post('/xero/updateparts/{id}', [XeroController::class, 'updateparts'])->name('xeroapi.updateparts');
    Route::post('/xero/invoicepartsendtoxero', [XeroController::class, 'invoicepartsendtoxero']);
    Route::post('/warrantyclaimsadmin/updatereimburse',
        [WarrantyClaimsAdminController::class, 'updatereimburse'])->name('warrantyclaimsadmin.updatereimburse');

    Route::post('/warrantyclaimsadmin/updatepartstrack',
        [WarrantyClaimsAdminController::class, 'updatepartstrack'])->name('warrantyclaimsadmin.updatepartstrack');
    Route::post('/xero/updatewarranty/{id}', [XeroController::class, 'updatewarranty'])->name('xeroapi.updatewarranty');

    Route::post('/warranty/paid-reimburse-refresh',
        [WarrantyClaimsAdminController::class, 'ReimburseRefresh'])->name('warrantyclaimsadmin.reimburserefresh');


    Route::resource('servicecommunications', ServiceCommunicationsController::class);

    Route::post('/servicecommunications/dropzone',
        [ServiceCommunicationsController::class, 'dropzoneStore'])->name('servicecommunications.storeDropzone');

    Route::post('/servicecommunications/delete-attachment/{id}',
        [ServiceCommunicationsController::class, 'DeleteAttachments'])->name('servicecommunications.DeleteAttachments');

    Route::get('/servicecommunications/downloadall/{file}', [ServiceCommunicationsController::class, 'DownloadAll']);

    Route::post('servicecommunications/GetAttachments', [ServiceCommunicationsController::class, 'GetAttachments']);

    Route::post('/servicecommunications/search',
        [ServiceCommunicationsController::class, 'ServiceSearch'])->name('servicecommunications.search');

    Route::post('/servicecommunications/servicehin',
        [ServiceCommunicationsController::class, 'ServiceSearchHins'])->name('servicecommunications.servicehin');

    Route::post('/servicecommunications/dealersearch',
        [ServiceCommunicationsController::class, 'ServiceDealerSearch'])->name('servicecommunications.dealersearch');

    Route::get('servicecommunications/dealer/index',
        [ServiceCommunicationsController::class, 'Dealerindex'])->name('servicecommunications.Dealerindex');

    Route::post('/servicecommunications/ServiceDelete', [ServiceCommunicationsController::class, 'DeleteService']);


    Route::post('/serviceapi/search-product-hull-id', [ServiceCommunicationsController::class, 'SearchByHullId']);

    Route::post('/serviceapi/search-hull-order', [ServiceCommunicationsController::class, 'SearchHullOrder']);

    Route::post('/serviceapi/service-post', [ServiceCommunicationsController::class, 'AssignService']);
    Route::post('/serviceapi/delete-servicehins', [ServiceCommunicationsController::class, 'DeleteServiceHins']);

    Route::post('/serviceapi/editservicehin', [ServiceCommunicationsController::class, 'EditServiceHins']);

    Route::post('/serviceapi/GetWarrantyClaimID', [ServiceCommunicationsController::class, 'GetWarrantyClaimID']);

    Route::resource('extension', \App\Http\Controllers\FileextensionController::class);

    Route::resource('tiers', \App\Http\Controllers\TierController::class)->middleware('DatabaseChanger');

    Route::resource('organizations',
        \App\Http\Controllers\OrganizationController::class)->middleware('DatabaseChanger');

    Route::get('extension/assign/extensions',
        [\App\Http\Controllers\FileextensionController::class, 'assign'])->name('extension.assign');

    Route::post('extension/assign/extensionstobrands',
        [\App\Http\Controllers\FileextensionController::class, 'GetExtensionsToAssign'])->name('GetExtensionsToAssign');
    Route::post('extension/assign/extensionstostore',
        [\App\Http\Controllers\FileextensionController::class, 'StoreExtension'])->name('extension.storeassigned');


// Only use specific resource methods if needed
    Route::resource('form-builder', FormBuilderController::class)->only(['index', 'store']);

// Custom routes
    Route::get('/form-builder/create', [FormBuilderController::class, 'create'])->name('form-builder.create');
    Route::get('/form-builder/list', [FormBuilderController::class, 'listForms'])->name('form-builder.list');
    Route::get('/form-builder/edit/{formName}', [FormBuilderController::class, 'editForm'])->name('form-builder.edit');
    Route::post('/form-builder/update/{formName}',
        [FormBuilderController::class, 'updateForm'])->name('form-builder.update');
    Route::get('/form-builder/show/{formName}', [FormBuilderController::class, 'showForm'])->name('form-builder.show');
    Route::delete('/form-builder/destroy/{formName}',
        [FormBuilderController::class, 'destroy'])->name('form-builder.destroy');
    Route::post('/form-builder/rename/{formName}',
        [FormBuilderController::class, 'renameForm'])->name('form-builder.rename');

    Route::post('/user/assignprospective-form', [UserController::class, 'assignFormToUser'])->name('user.assignForm');

    Route::post('/form-builder/save-required',
        [FormBuilderController::class, 'saveRequired'])->name('form-builder.required.save');
    Route::post('/users/update/serviceterms',
        [ProspectiveDealersController::class, 'UpdateProspectiveTerms'])->name('users.update-serviceterms');

    Route::post('/forms/assign-products', [FormBuilderController::class, 'assignProducts']);


    Route::get('/_chat_index_pdfs', function () {
        \Log::info('Dispatching OCR job');
        dispatch(new \App\Jobs\IndexChatPdfsJob());

        return 'Job dispatched';
    });


    /*    Route::get('/_chat_generate_embeddings', function () {

            ini_set('memory_limit', '-1');
            set_time_limit(0);

            function getEmbedding(string $text): ?array
            {
                if (mb_strlen(trim($text)) < 20) {
                    return null; // skip useless chunks
                }

                $payload = [
                    'model' => 'text-embedding-3-small',
                    'input' => mb_substr($text, 0, 8000),
                ];

                $ch = curl_init('https://api.openai.com/v1/embeddings');
                curl_setopt_array($ch, [
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer ' . env('OPENAI_API_KEY'),
                        'Content-Type: application/json',
                    ],
                    CURLOPT_POST => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 60,
                    CURLOPT_POSTFIELDS => json_encode($payload),
                ]);

                $raw = curl_exec($ch);
                curl_close($ch);

                $res = json_decode($raw, true);

                if (!isset($res['data'][0]['embedding'])) {
                    logger()->error('Embedding failed', ['response' => $res]);
                    return null;
                }

                return $res['data'][0]['embedding'];
            }

            $processed = 0;
            $skipped   = 0;

            DB::table('chat_documents')
              ->select('id', 'content') // 🔥 CRITICAL FIX
              ->whereNull('embedding')
              ->orderBy('id')
              ->chunkById(10, function ($rows) use (&$processed, &$skipped) {

                  foreach ($rows as $row) {

                      $embedding = getEmbedding($row->content);

                      if (!$embedding) {
                          $skipped++;
                          continue;
                      }

                      DB::table('chat_documents')
                        ->where('id', $row->id)
                        ->update([
                            'embedding' => json_encode($embedding),
                        ]);

                      $processed++;
                      usleep(150000); // rate-limit safety
                  }
              });

            return response()->json([
                'processed' => $processed,
                'skipped'   => $skipped,
            ]);
        });*/


    Route::resource('chat', \App\Http\Controllers\ChatController::class);
    /*  Route::get('/chat', function () {
          return view('chat');
      });*/
    Route::post('/chat/ask', [ChatController::class, 'ask']);

});

Route::domain('jr3vkcdiapjwdmsokrqiwwhtuqhk0givr0foekdp0kjmt1.tojero.com')->group(function () {

    Route::get('/login',[OtpLoginController::class,'loginForm']);

    Route::post('/send-otp',[OtpLoginController::class,'sendOtp']);

    Route::get('/otp',[OtpLoginController::class,'otpForm'])->name('otp.form');

    Route::post('/verify-otp',[OtpLoginController::class,'verifyOtp']);

    Route::post('/resend-otp', [OtpLoginController::class,'resendOtp'])->name('resend.otp');

});


Route::get('/home/query', [App\Http\Controllers\HomeController::class, 'runQuery'])->name('runQuery');

Route::get('/loginroot', [
    \App\Http\Controllers\Auth\LoginController::class,
    'showAdminLoginForm'
])->name('auth.loginroot')->middleware('DatabaseChanger');
Route::post('/loginroot/login', [
    \App\Http\Controllers\Auth\LoginController::class,
    'loginroot'
])->name('auth.loginrootcheck')->middleware('DatabaseChanger');

Route::get('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->middleware('DatabaseChanger');

//
//Admin Pages

//Route::get('/admin/home', [App\Http\Controllers\HomeController::class, 'adminHome'])
//   ->name('admin.home')->middleware('is_admin');
Route::get('/', function () {
    if (\Auth::check()) {

        $user = Auth::user();

        if ($user[ 'delete_status' ] == 1) {

            Auth::logout();
            Session::flush();
            abort(403, 'Please Contact System Admin');

        }

        return redirect('/home');
        if ($user->hasRole('admin') || $user->hasRole('Admin') || $user->hasRole('SuperAdmin')) {
            return redirect()->route('admindashboard');
        } elseif ($user->hasRole('Prospective Dealer')) {

            return redirect()->route('prospectivedealer.index');

        } else {
            return redirect()->route('product-orders.index');
        }
        //return redirect('/boat-orders');
    } else {
        return view('auth.login');
    }
    //return view('welcome');
})->middleware(['auth', 'DatabaseChanger']);

Auth::routes([
    'register' => false, // Registration Routes...
]);
/*
Route::group(['prefix' => 'libraries', 'middleware' => ['web', 'auth']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});*/

