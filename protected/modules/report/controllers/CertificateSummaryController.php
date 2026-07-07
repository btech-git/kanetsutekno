<?php

class CertificateSummaryController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('certificateReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $certificate = Search::bind(new CertificateHeader('search'), isset($_GET['CertificateHeader']) ? $_GET['CertificateHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $status = (isset($_GET['Status'])) ? $_GET['Status'] : '';
        
        $customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

        $certificateSummary = new CertificateSummary($certificate->search());
        $certificateSummary->setupLoading();
        $certificateSummary->setupPaging($pageSize, $currentPage);
        $certificateSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerId' => $customerId,
        );
        $certificateSummary->setupFilter($filters);

        $this->render('summary', array(
            'certificate' => $certificate,
            'certificateSummary' => $certificateSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerId' => $customerId,
        ));
    }
}

