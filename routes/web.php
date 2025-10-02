<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/**
 * @description This are system generated Auth Routes
 */
Auth::routes(['register' => true]);

Route::group( ['middleware' => ['auth','currencies']], function()
{
/**
 * @description Maps to the Home route and redirects a user to the dashboard.
 */
Route::get('/', 'HomeController@index')->name('welcome');
/**
 * @description Returns the dashboard (Home) view.
 */
Route::get('/home', 'HomeController@index')->name('home');

/**
 * @description Returns the dashboard (Home) view.
 */
Route::get('/docs', 'HomeController@docs')->name('docs');
Route::get('/customer/{id}/idDocument','CustomerController@idDocument')->name('customerIdDocument');
Route::get('/customer/{id}/kyc','CustomerController@kyc')->name('kyc');
Route::post('/customer/{id}/saveKyc','CustomerController@saveKyc')->name('saveKyc');
/**
 * @description Returns the search results from the customer table in the database
 */
Route::post('/customerSearch','CustomerController@search')->name('customerSearch');
/**
 * @description Uploads via an ajax call the cropped image for a customer.
 * @param id ID of customer
 */
Route::post('image-crop/{id}', 'ImageController@imageCropPost')->name('imageCrop');
/**
 * @description Returns a page for the upload of a customer picture via ajax
 * @param id ID of the customer 
 */
Route::get('/customerPicture/{id}','CustomerController@customerPicture')->name('customerPicture');
/**
 * @description Generates an excel export of all the customers in the system.
 */
Route::get('/customer/excel','CustomerController@indexExcel')->name('customerExcelExport');

/**
 * @index Show the main view
 * @create Show the view to create a customer
 * @store Save a customer in the database
 * @edit Show the view to edit a customer
 * @update Update customer data in database
 * @destroy Delete a customer in database
 */
Route::resource('/customer', 'CustomerController');
/**
 * @description Returns the search results from the blacklist table in the database
 */
Route::post('/blacklistSearch','BlacklistController@search')->name('blacklistSearch');

/**
 * @index Show the main view
 * @create Show the view to add an entry into the blacklist
 * @store Save an entry into the blacklist in database
 * @edit Show the view to edit a blacklist entry
 * @update Update entyry data in database
 * @destroy Delete a blacklist entry in database
 */
Route::resource('/blacklist', 'BlacklistController');

/**
 * @index Show the main view
 * @create Show the view to create a branch
 * @store Save a branch in database
 * @edit Show the view to edit a branch
 * @update Update branch data in database
 * @destroy Delete a branch in database
 */
Route::resource('/branch', 'BranchController');
/**
 * @description Generates an pdf export of the forex transaction
 * @param id ID of the transfer
 */
Route::get('/forex/{id}/pdf', 'ForexController@pdf')->name('forexPDF');
/**
 * @description Generates an excel export of the forex transaction
 * @param id ID of the transfer
 */
Route::get('/forex/{id}/excel', 'ForexController@excel')->name('forexExcelExport');
/**
 * @create page for the creation of a forex transaction for a customer.
 * @param id ID of the customer doing the transfer
 */
Route::get('/forex/{id}/create', 'ForexController@create')->name('createForex');
/**
 * @filtered Returns the filtered collection of forex transaction
 * @param startDate Start date for the date range
 * @param startTime Start time for the date range
 * @param endDate End date for the date range
 * @param endTime End time for the date range
 * @param branch_id branch_id selected
 * @param type type of transaction
 * @param provider provider of transfer service
 */
Route::get('/forex/filtered/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}', 'ForexController@filtered')->name('filteredForex');
/**
 * @indexExcel Generates the filtered Excel export
 * @param startDate Start date for the date range
 * @param startTime Start time for the date range
 * @param endDate End date for the date range
 * @param endTime End time for the date range
 * @param branch_id branch_id selected
 * @param type type of transaction
 * @param provider provider of transfer service
 */
Route::get('/forex/excel/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}', 'ForexController@indexExcel')->name('filteredForexExcel');
/**
 * @description Post Route for the processing of the filters selected on the forex transaction index page.It processes the post variables and redirects to the filtred result url.
 */
Route::post('/filterForex', 'ForexController@filter')->name('filterForex');

/**
 * @index Show the main view
 * @create Show the view to create a forex transaction
 * @store Save a forex transaction in database
 * @edit Show the view to edit a forex transaction
 * @update Update forex transaction data in database
 * @destroy Delete a forex transaction in database
 */
Route::resource('/forex', 'ForexController');

/**
 * @index Show the main view
 * @create Show the view to create an id document
 * @store Save an id document in database
 * @edit Show the view to edit an id document
 * @update Update id document data in database
 * @destroy Delete an id document in database
 */
Route::resource('/idDocument', 'IDDocumentController');

/**
 * @index Show the main view
 * @store mark a transaction as suspicious
 */
Route::resource('/suspicious', 'SuspiciousController');
/**
 * @description Generates an pdf export of the transfer
 * @param id ID of the transfer
 */
Route::get('/transfer/{id}/pdf', 'TransferController@pdf')->name('transferPDF');
/**
 * @description Generates an excel export of the transfer
 * @param id ID of the transfer
 */
Route::get('/transfer/{id}/excel', 'TransferController@excel')->name('tranferExcelExport');
/**
 * @create page for the creation of a money transfer for a customer.
 * @param id ID of the customer doing the transfer
 */
Route::get('/transfer/{id}/create', 'TransferController@create')->name('createTransfer');
Route::get('/importTransfer', 'TransferController@import')->name('importTransfer');
Route::post('/transferImport/save', 'TransferController@importSave')->name('importTransferSave');
Route::post('/transferImport/single/save', 'TransferController@importSingleSave')->name('importTransferSingleSave');
Route::post('/transferImport/new/single/save', 'TransferController@importNewSingleSave')->name('importTransferNewSingleSave');
/**
 * @filtered Returns the filtered collection of transfers
 * @param startDate Start date for the date range
 * @param startTime Start time for the date range
 * @param endDate End date for the date range
 * @param endTime End time for the date range
 * @param branch_id branch_id selected
 * @param type type of transaction
 * @param provider provider of transfer service
 */
Route::get('/transfer/filtered/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}/{provider}', 'TransferController@filtered')->name('filteredTransfer');
/**
 * @indexExcel Generates the filtered Excel export
 * @param startDate Start date for the date range
 * @param startTime Start time for the date range
 * @param endDate End date for the date range
 * @param endTime End time for the date range
 * @param branch_id branch_id selected
 * @param type type of transaction
 * @param provider provider of transfer service
 */
Route::get('/transfer/excel/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}/{provider}', 'TransferController@indexExcel')->name('filteredTransferExcel');
/**
 * @description Post Route for the processing of the filters selected on the transfers index page.It processes the post variables and redirects to the filtred result url.
 */
Route::post('/filterTransfer', 'TransferController@filter')->name('filterTransfer');

Route::get('/escalated/transfer/filtered/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}/{provider}', 'TransferController@escalatedFiltered')->name('filteredEscalatedTransfer');
Route::post('/filterEscalatedTransfer', 'TransferController@escalatedFilter')->name('filterEscalatedTransfer');

/**
 * @description Upload supporting document for a transfer
 * @param id ID of the transfer
 */
Route::post('/transfer/{id}/upload-document', 'TransferController@uploadDocument')->name('transfer.uploadDocument');

/**
 * @index Show the main view
 * @create Show the view to create a money transfer entry
 * @store Save a money transfer entry in database
 * @edit Show the view to edit a money transfer entry
 * @update Update money transfer entry data in database
 * @destroy Delete a money transfer entry in database
 */
Route::resource('/transfer', 'TransferController');
/**
 * @description This is a show page that maps to exchangeRate.create that is used to set the current exchange rate for a currency
 * @param id ID of the currency 
 */
Route::get('/exchangeRate/create/{id}','ExchangeRateController@create')->name('getExchangeRate');

/**
 * @index Show the main view
 * @create Show the view to create the exchange rate for a currency
 * @store Save the exchange rate for a currency in database
 * @edit Show the view to edit the exchange rate for a currency
 * @update Update the exchange rate for a currency in database
 * @destroy Delete the exchange rate for a currency in database
 */
Route::resource('/exchangeRate','ExchangeRateController');
/**
 * @description Saves the order value of the currency via ajax upon sorting of the currencies table on currency.index
 */
Route::post('/currency/sortable','CurrencyController@sortable')->name('sortCurrency');
/**
 * @description Get the current currency rate from the database.
 * @param id ID of the currency 
 */
Route::get('/currencyRate/{id}','CurrencyController@getRate')->name('currencyRate');

/**
 * @index Show the main view
 * @create Show the view to create a currency
 * @store Save a currency in database
 * @edit Show the view to edit a currency
 * @update Update currency data in database
 * @destroy Delete a currency in database
 */
Route::resource('/currency','CurrencyController');

/**
 * @index Show the main view
 * @create Show the view to create a user
 * @store Save a user in database
 * @edit Show the view to edit a user
 * @update Update user data in database
 * @destroy Delete a user in database
 */
// Route::post('/ImportTransaction/', 'forexController@importSave')->name('importTransferSave');
// Route::get('/file-export','ForexController@fileExport')->name('fileExport');
Route::get('/forex/{id}/file-export', 'ForexController@fileExport')->name('fileExport');
Route::get('/transfer/{id}/fileTransferExcel','TransferController@fileTransferExcel')->name('fileTransferExcel');
Route::get('/transferExcel','ForexController@fileExport')->name('transferExcel');
Route::get('/downloadFile','TransferController@downloadFile')->name('downloadFile');
Route::resource('/transferProvider', 'TransferProviderController');
Route::resource('/user', 'UserController');
});

/**
 * @description Route used to run a cache:clear command from the browser on deployment.
 */
Route::get('/clearCache','UserController@clearCache')->name('clearCache');

