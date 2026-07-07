<?php

class TransactionOrderSummaryController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('transactionOrderReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $transactionOrder = Search::bind(new TransactionOrder('search'), isset($_GET['TransactionOrder']) ? $_GET['TransactionOrder'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $status = (isset($_GET['Status'])) ? $_GET['Status'] : '';
        
//        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
        $customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

        $transactionOrderSummary = new TransactionOrderSummary($transactionOrder->search());
        $transactionOrderSummary->setupLoading();
        $transactionOrderSummary->setupPaging($pageSize, $currentPage);
        $transactionOrderSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerId' => $customerId,
        );
        $transactionOrderSummary->setupFilter($filters);

        $this->render('summary', array(
            'transactionOrder' => $transactionOrder,
            'transactionOrderSummary' => $transactionOrderSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerId' => $customerId,
        ));
    }
}

