<?php

class PurchaseOrderSummaryController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('purchaseOrderReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $purchaseOrder = Search::bind(new PurchaseOrderHeader('search'), isset($_GET['PurchaseOrderHeader']) ? $_GET['PurchaseOrderHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
        $supplierId = (isset($_POST['SupplierId'])) ? $_POST['SupplierId'] : '';

        $purchaseOrderSummary = new PurchaseOrderSummary($purchaseOrder->search());
        $purchaseOrderSummary->setupLoading();
        $purchaseOrderSummary->setupPaging($pageSize, $currentPage);
        $purchaseOrderSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'supplierName' => $supplierName,
        );
        $purchaseOrderSummary->setupFilter($filters);
        
        count($purchaseOrderSummary->dataProvider->data);

        $this->render('summary', array(
            'purchaseOrder' => $purchaseOrder,
            'purchaseOrderSummary' => $purchaseOrderSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
            'supplierId' => $supplierId
        ));
    }
}

