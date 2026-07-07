<?php

class OrderTransactionShortController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('saleOrderReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $orderTransactionHeader = Search::bind(new OrderTransactionHeader('search'), isset($_GET['OrderTransactionHeader']) ? $_GET['OrderTransactionHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $customerName = (isset($_GET['CustomerName'])) ? $_GET['CustomerName'] : '';

        $orderTransactionSummary = new OrderTransactionSummary($orderTransactionHeader->search());
        $orderTransactionSummary->setupLoading();
        $orderTransactionSummary->setupPaging($pageSize, $currentPage);
        $orderTransactionSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerName' => $customerName,
        );
        $orderTransactionSummary->setupFilter($filters);

        $this->render('summary', array(
            'orderTransactionHeader' => $orderTransactionHeader,
            'orderTransactionSummary' => $orderTransactionSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerName' => $customerName,
        ));
    }
}

