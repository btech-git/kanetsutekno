<?php

class ProcessHeatingController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('transactionOrderCreate') || Yii::app()->user->checkAccess('transactionOrderEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionBatchProcessList() {
        $batchProcessHeader = Search::bind(new BatchProcessHeader('search'), isset($_GET['BatchProcessHeader']) ? $_GET['BatchProcessHeader'] : '');
        $batchProcessHeaderDataProvider = $batchProcessHeader->search();
        $batchProcessHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('batchProcessList', array(
            'batchProcessHeader' => $batchProcessHeader,
            'batchProcessHeaderDataProvider' => $batchProcessHeaderDataProvider,
        ));
    }

    public function actionCreate($batchProcessId) {
        $processHeating = $this->instantiate(null);
        $processHeating->header->batch_process_header_id = $batchProcessId;
        $processHeating->header->date = date('Y-m-d');
        $processHeating->header->admin_id = Yii::app()->user->id;
        
        if (isset($_POST['Submit'])) {
            $this->loadState($processHeating);

            $processHeating->header->cn_month = date('n', strtotime($processHeating->header->date));
            $processHeating->header->cn_year = date('y', strtotime($processHeating->header->date));
			
            if ($processHeating->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $processHeating->header->id));
        }

        $this->render('create', array(
            'processHeating' => $processHeating,
        ));
    }

    public function actionUpdate($id) {
        $processHeating = $this->instantiate($id);

        if (isset($_POST['Submit']) ) {
            $this->loadState($processHeating);
            
            if ($processHeating->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $processHeating->header->id));
        }

        $this->render('update', array(
            'processHeating' => $processHeating,
        ));
    }

    public function actionView($id) {
        $processHeating = $this->loadModel($id);

        $this->render('view', array(
            'processHeating' => $processHeating,
        ));
    }

//    public function actionMemo($id) {
//        $this->layout = '//layouts/memo';
//        $processHeating = $this->loadModel($id);
//
//        $this->render('memo', array(
//            'transactionOrder' => $processHeating,
//        ));
//    }

    public function actionAdmin() {
        $processHeating = Search::bind(new ProcessHeating('search'), isset($_GET['ProcessHeating']) ? $_GET['ProcessHeating'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $processHeating->resetScope()->search();
        $dataProvider->criteria->with = array('batchProcessHeader');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);
        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'processHeating' => $processHeating,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->header->certificateHeaders != NULL) {
                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
            } else {
                $model->header->delete();
            }
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }
      
    public function instantiate($id) {
        if (empty($id))
            $processHeating = new ProcessHeatingTransaction(new ProcessHeating());
        else {
            $processHeatingOnly = $this->loadModel($id);
            $processHeating = new ProcessHeatingTransaction($processHeatingOnly);
        }

        return $processHeating;
    }

    public function loadModel($id) {
        $model = ProcessHeating::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($processHeating) {
        if (isset($_POST['ProcessHeating'])) {
            $processHeating->header->attributes = $_POST['ProcessHeating'];
        }
    }
}
