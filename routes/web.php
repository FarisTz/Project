<?php
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\ReturnPurchaseController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TransferController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\WareHouseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ReportController;








Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //brand
    Route::resource('brands', BrandController::class);
    Route::get('brands/{id}/delete',[BrandController::class,'delete'])->name('brands.delete');

    // Supplier Routes
    Route::resource('suppliers', SupplierController::class);
    Route::get('suppliers/{id}/delete',[SupplierController::class,'delete'])->name('suppliers.delete');

    // Customer Routes
    Route::resource('customers', CustomerController::class);
    Route::get('customers/{id}/delete',[CustomerController::class,'delete'])->name('customers.delete');

    //unit
    Route::resource('units', UnitController::class);
    Route::get('units/{id}/delete',[UnitController::class,'delete'])->name('units.delete');

    //Ctegory
    Route::resource('categories',CategoryController::class);
    Route::get('categories/{id}/delete',[CategoryController::class,'destroy'])->name('categories.delete');

    //WareHouse
    Route::resource('warehouse', WareHouseController::class);
    Route::get('warehouse/{id}/delete',[WareHouseController::class, 'delete'])->name('warehouse.delete');

    // Products
    Route::resource('product', ProductController::class);
    Route::get('product/{id}/delete',[ProductController::class, 'delete'])->name('product.delete');
    Route::delete('/products/{product}/images/{image}', [ProductController::class, 'removeImage'])->name('products.images.destroy');


    //purchase
    Route::controller(PurchaseController::class)->group(function(){
    Route::get('/all/purchase', 'AllPurchase')->name('all.purchase');
    Route::get('/add/purchase', 'AddPurchase')->name('add.purchase');
    Route::get('/purchase/product/search', 'PurchaseProductSearch')->name('purchase.product.search');

    Route::post('/store/purchase', 'StorePurchase')->name('store.purchase');
    Route::get('/edit/purchase/{id}', 'EditPurchase')->name('edit.purchase');
    Route::post('/update/purchase/{id}', 'UpdatePurchase')->name('update.purchase');

    Route::get('/details/purchase/{id}', 'DetailsPurchase')->name('details.purchase');
    Route::get('/invoice/purchase/{id}', 'InvoicePurchase')->name('invoice.purchase');
    Route::get('/delete/purchase/{id}', 'DeletePurchase')->name('delete.purchase');

});

    //ReturnPurchaseController
    Route::controller(ReturnPurchaseController::class)->group(function(){
    Route::get('/all/return/purchase', 'AllReturnPurchase')->name('all.return.purchase');
    Route::get('/add/return/purchase', 'AddReturnPurchase')->name('add.return.purchase');
    Route::post('/store/return/purchase', 'StoreReturnPurchase')->name('store.return.purchase');

    Route::get('/details/return/purchase/{id}', 'DetailsReturnPurchase')->name('details.return.purchase');
    Route::get('/invoice/return/purchase/{id}', 'InvoiceReturnPurchase')->name('invoice.return.purchase');
    Route::get('/edit/return/purchase/{id}', 'EditReturnPurchase')->name('edit.return.purchase');
    Route::post('/update/return/purchase/{id}', 'UpdateReturnPurchase')->name('update.return.purchase');
    Route::get('/delete/return/purchase/{id}', 'DeleteReturnPurchase')->name('delete.return.purchase');

});


    //Sales

        Route::controller(SaleController::class)->group(function(){
            Route::get('/all/sale', 'AllSales')->name('all.sale');
            Route::get('/add/sale', 'AddSales')->name('add.sale');
            Route::post('/store/sale', 'StoreSales')->name('store.sale');
            Route::get('/edit/sale/{id}', 'EditSales')->name('edit.sale');
            Route::post('/update/sale/{id}', 'UpdateSales')->name('update.sale');
            Route::get('/delete/sale/{id}', 'DeleteSales')->name('delete.sale');
            Route::get('/details/sale/{id}', 'DetailsSales')->name('details.sale');
            Route::get('/invoice/sale/{id}', 'InvoiceSales')->name('invoice.sale');


        });


        // transfer
        Route::controller(TransferController::class)->group(function(){
                Route::get('/all/transfer', 'AllTransfer')->name('all.transfer');
                Route::get('/add/transfer', 'AddTransfer')->name('add.transfer');
                Route::post('/store/transfer', 'StoreTransfer')->name('store.transfer');
                Route::get('/edit/transfer/{id}', 'EditTransfer')->name('edit.transfer');
                Route::post('/update/transfer/{id}', 'UpdateTransfer')->name('update.transfer');
                Route::get('/delete/transfer/{id}', 'DeleteTransfer')->name('delete.transfer');
                Route::get('/details/transfer/{id}', 'DetailsTransfer')->name('details.transfer');

        });





        // Report
        Route::controller(ReportController::class)->group(function(){
    Route::get('/all/report', 'AllReport')->name('all.report');
    Route::get('/purchase/return/report', 'PurchaseReturnReport')->name('purchase.return.report');

    Route::get('/sale/report', 'SaleReport')->name('sale.report');
    Route::get('/sale/return/report', 'SaleReturnReport')->name('sale.return.report');
    Route::get('/product/stock/report', 'ProductStockReport')->name('product.stock.report');

    Route::get('/filter-purchases', 'FilterPurchases')->name('filter-purchases');
    Route::get('/filter-sales', 'FilterSales')->name('filter-sales');

});



    //Admin Logout
    Route::get('/logout', [AdminController::class, 'AdminLogOut'])->name('admin.logout');
});

require __DIR__.'/auth.php';
