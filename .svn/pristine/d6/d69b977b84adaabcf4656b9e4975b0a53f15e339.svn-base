<?php

class WorkOrderSummaryController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('workOrderReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $workOrder = Search::bind(new WorkOrderHeader('search'), isset($_GET['WorkOrderHeader']) ? $_GET['WorkOrderHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $status = (isset($_GET['Status'])) ? $_GET['Status'] : '';
        
        $customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

        $workOrderSummary = new WorkOrderSummary($workOrder->search());
        $workOrderSummary->setupLoading();
        $workOrderSummary->setupPaging($pageSize, $currentPage);
        $workOrderSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerId' => $customerId,
        );
        $workOrderSummary->setupFilter($filters);

        $this->render('summary', array(
            'workOrder' => $workOrder,
            'workOrderSummary' => $workOrderSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerId' => $customerId,
        ));
    }
}

