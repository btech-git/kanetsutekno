<?php

class BatchProcessController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('workOrderCreate') || Yii::app()->user->checkAccess('workOrderEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $batchProcess = $this->instantiate(null);
        $batchProcess->header->admin_id = Yii::app()->user->id;
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $workOrderHeader = Search::bind(new WorkOrderHeader('search'), isset($_GET["WorkOrderHeader"]) ? $_GET["WorkOrderHeader"] : array());
        $workOrderHeaderDataProvider = $workOrderHeader->searchByBatchProcess();
        $workOrderHeaderDataProvider->criteria->with = array(
            'saleOrder:resetScope' => array(
                'with' => array(
                    'customer:resetScope',
                )
            )
        );

        $workOrderHeaderDataProvider->criteria->compare("customer.company", $customerCompany, true);
        $workOrderHeaderDataProvider->criteria->order = 't.date DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($batchProcess);

//            $batchProcess->header->cn_month = date('n', strtotime($batchProcess->header->date));
//            $batchProcess->header->cn_year = date('y', strtotime($batchProcess->header->date));
            $batchProcess->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($batchProcess->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($batchProcess->header->date)));
            
            if ($batchProcess->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $batchProcess->header->id));
        }

        $this->render('create', array(
            'batchProcess' => $batchProcess,
            'workOrderHeader' => $workOrderHeader,
            'workOrderHeaderDataProvider' => $workOrderHeaderDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionUpdate($id) {
        $batchProcess = $this->instantiate($id);
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $workOrderHeader = Search::bind(new WorkOrderHeader('search'), isset($_GET["WorkOrderHeader"]) ? $_GET["WorkOrderHeader"] : array());
        $workOrderHeaderDataProvider = $workOrderHeader->searchByBatchProcess();
        $workOrderHeaderDataProvider->criteria->with = array(
            'saleOrder:resetScope' => array(
                'with' => array(
                    'customer:resetScope',
                    'processType:resetScope',
                )
            )
        );

        $workOrderHeaderDataProvider->criteria->addCondition("processType.is_using_depth = :is_using_depth");
        $workOrderHeaderDataProvider->criteria->params[':is_using_depth'] = 0;
        $workOrderHeaderDataProvider->criteria->compare("customer.company", $customerCompany, true);
        $workOrderHeaderDataProvider->criteria->order = 't.date DESC';

        if (isset($_POST['Submit']) ) {

            $this->loadState($batchProcess);
            if ($batchProcess->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $batchProcess->header->id));
        }

        $this->render('update', array(
            'batchProcess' => $batchProcess,
            'workOrderHeader' => $workOrderHeader,
            'workOrderHeaderDataProvider' => $workOrderHeaderDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionView($id) {
        $batchProcess = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('batch_process_header_id', $batchProcess->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('BatchProcessDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($batchProcess->batchProcessDetails),
            ),
        ));

        $this->render('view', array(
            'batchProcess' => $batchProcess,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionImage($id) {
        
        $batchProcess = $this->instantiate($id);

        if (!empty($_FILES)) {
            $targetDir = dirname(Yii::app()->request->scriptFile) . '/images/batchProcess/';
            $fileName = CUploadedFile::getInstanceByName('uploading');
 
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['uploading']['tmp_name'], $targetFile)) {
                $batchProcess->header->filename = $fileName;
                if ($batchProcess->header->save(true, array('filename'))) {
                    $this->redirect(array('view', 'id' => $batchProcess->header->id));
                }
            }
        }

        $this->render('changeImage', array(
            'batchProcess' => $batchProcess,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $batchProcess = $this->loadModel($id);

        $this->render('memo', array(
            'batchProcess' => $batchProcess,
        ));
    }

    public function actionAdmin() {
        $batchProcess = Search::bind(new BatchProcessHeader('search'), isset($_GET['BatchProcessHeader']) ? $_GET['BatchProcessHeader'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $batchProcess->resetScope()->search();
        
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
            'batchProcess' => $batchProcess,
            'dataProvider' => $dataProvider,
        ));
    }
    
//    public function actionDelete($id) {
//        if (Yii::app()->request->isPostRequest) {
//            $model = $this->instantiate($id);
//
//            if ($model->header->certificateHeaders != NULL) {
//                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
//            } else {
//                $model->header->delete();
//            }
//        }
//        else
//            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
//    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $batchProcess = $this->instantiate($id);

            $this->loadState($batchProcess);

            if (isset($_POST['BatchProcessHeader']['process_type_id']))
                $batchProcess->resetDetail($_POST['BatchProcessHeader']['process_type_id']);

            $this->renderPartial('_detail', array(
                'batchProcess' => $batchProcess,
            ));
        }
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $batchProcess = $this->instantiate($id);
            $this->loadState($batchProcess);
            
            if (isset($_POST['selectedIds'])) {
                $ids = array();
                $ids = $_POST['selectedIds'];

                foreach ($ids as $id) {
                    $batchProcess->addDetail($id);
                }
            }
            
            $this->renderPartial('_detail', array(
                'batchProcess' => $batchProcess,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $batchProcess = $this->instantiate($id);

            $this->loadState($batchProcess);

            $batchProcess->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'batchProcess' => $batchProcess,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $batchProcess = new BatchProcess(new BatchProcessHeader(), array());
        else {
            $batchProcessHeader = $this->loadModel($id);
            $batchProcess = new BatchProcess($batchProcessHeader, $batchProcessHeader->batchProcessDetails);
        }

        return $batchProcess;
    }

    public function loadModel($id) {
        $model = BatchProcessHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState(&$batchProcess) {
        if (isset($_POST["BatchProcessHeader"])) {
            $batchProcess->header->attributes = $_POST["BatchProcessHeader"];
        }

        if (isset($_POST["BatchProcessDetail"])) {
            foreach ($_POST["BatchProcessDetail"] as $i => $item) {
                if (isset($batchProcess->details[$i])) {
                    $batchProcess->details[$i]->attributes = $item;
                } else {
                    $detail = new BatchProcessDetail();
                    $detail->attributes = $item;
                    $batchProcess->details[] = $detail;
                }
            }
            if (count($_POST["BatchProcessDetail"]) < count($batchProcess->details))
                array_splice($batchProcess->details, $i + 1);
        }
        else
            $batchProcess->details = array();
    }

}
