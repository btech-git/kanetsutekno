<?php

class ProcessTempering3Controller extends Controller {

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
            if (!(Yii::app()->user->checkAccess('deliveryTransactionCreate') || Yii::app()->user->checkAccess('deliveryTransactionEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $processTempering3 = $this->instantiate(null);
        $processTempering3->header->admin_id = Yii::app()->user->id;
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $workOrderHeader = Search::bind(new WorkOrderHeader('search'), isset($_GET["WorkOrderHeader"]) ? $_GET["WorkOrderHeader"] : array());
        $workOrderHeaderDataProvider = $workOrderHeader->searchByProcessTempering3();
        $workOrderHeaderDataProvider->criteria->with = array(
            'saleOrder:resetScope' => array(
                'with' => array(
                    'customer:resetScope'
                )
            )
        );
        
        $workOrderHeaderDataProvider->criteria->compare("customer.company", $customerCompany, true);
        $workOrderHeaderDataProvider->criteria->order = 't.date DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($processTempering3);

            $processTempering3->header->cn_month = date('n', strtotime($processTempering3->header->date));
            $processTempering3->header->cn_year = date('y', strtotime($processTempering3->header->date));

            if ($processTempering3->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $processTempering3->header->id));
        }

        $this->render('create', array(
            'processTempering3' => $processTempering3,
            'workOrderHeader' => $workOrderHeader,
            'workOrderHeaderDataProvider' => $workOrderHeaderDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionUpdate($id) {
        $processTempering3 = $this->instantiate($id);

        if (isset($_POST['Submit']) ) {

            $this->loadState($processTempering3);
            if ($processTempering3->save(Yii::app()->db)) 
                    $this->redirect(array('view', 'id' => $processTempering3->header->id));
        }

        $this->render('update', array(
            'processTempering3' => $processTempering3,
        ));
    }

    public function actionView($id) {
        $processTempering3 = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('process_tempering_3_header_id', $processTempering3->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('ProcessTempering3Detail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($processTempering3->processTempering3Details),
            ),
        ));

        $this->render('view', array(
            'processTempering3' => $processTempering3,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

//    public function actionMemo($id) {
//        $this->layout = '//layouts/memo';
//        $processTempering3 = $this->loadModel($id);
//
//        $this->render('memo', array(
//            'batchProcess' => $processTempering3,
//        ));
//    }

//    public function actionAdmin() {
//        $deliveryTransaction = Search::bind(new DeliveryTransaction('search'), isset($_GET['DeliveryTransaction']) ? $_GET['DeliveryTransaction'] : array());
//        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
//        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
//        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';
//
//        if (isset($_GET['pageSize'])) {
//            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
//            unset($_GET['pageSize']);
//        }
//
//        $dataProvider = $deliveryTransaction->resetScope()->search();
//        
//        $dataProvider->criteria->with = array(
//            'saleOrder:resetScope' => array(
//                'with' => array(
//                    'customer:resetScope'
//                )
//            )
//        );
//
//        $dataProvider->criteria->compare("customer.company", $customerCompany, true);
//        $dataProvider->criteria->compare("saleOrder.cn_ordinal", $cnOrdinal);
//        $dataProvider->criteria->compare("saleOrder.cn_month", $cnMonth);
//        $dataProvider->criteria->compare("saleOrder.cn_year", $cnYear);
//
//        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
//        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
//
//        if ($startDate != '' || $endDate != '') {
//            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
//            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;
//
//            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
//        }
//
//        if (!empty($date))
//            $dataProvider->criteria->compare('t.date', $date, TRUE);
//
//        $dataProvider->criteria->compare('t.is_inactive', 0);
//        $dataProvider->criteria->order = 't.id DESC';
//
//        $this->render('admin', array(
//            'deliveryTransaction' => $deliveryTransaction,
//            'dataProvider' => $dataProvider,
//            'customerCompany' => $customerCompany,
//            'cnOrdinal' => $cnOrdinal,
//            'cnMonth' => $cnMonth,
//            'cnYear' => $cnYear,
//        ));
//    }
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

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $processTempering3 = $this->instantiate($id);
            $this->loadState($processTempering3);
            
            if (isset($_POST['selectedIds'])) {
                $ids = array();
                $ids = $_POST['selectedIds'];

                foreach ($ids as $id) {
                    $processTempering3->addDetail($id);
                }
            }
            
            $this->renderPartial('_detail', array(
                'processTempering3' => $processTempering3,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $processTempering3 = $this->instantiate($id);

            $this->loadState($processTempering3);

            $processTempering3->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'processTempering3' => $processTempering3,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $processTempering3 = new ProcessTempering3(new ProcessTempering3Header(), array());
        else {
            $processTempering3Header = $this->loadModel($id);
            $processTempering3 = new ProcessTempering3($processTempering3Header, $processTempering3Header->processTempering3Details);
        }

        return $processTempering3;
    }

    public function loadModel($id) {
        $model = ProcessTempering3Header::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState(&$processTempering3) {
        if (isset($_POST["ProcessTempering3Header"])) {
            $processTempering3->header->attributes = $_POST["ProcessTempering3Header"];
        }

        if (isset($_POST["ProcessTempering3Detail"])) {
            foreach ($_POST["ProcessTempering3Detail"] as $i => $item) {
                if (isset($processTempering3->details[$i])) {
                    $processTempering3->details[$i]->attributes = $item;
                } else {
                    $detail = new ProcessTempering3Detail();
                    $detail->attributes = $item;
                    $processTempering3->details[] = $detail;
                }
            }
            if (count($_POST["ProcessTempering3Detail"]) < count($processTempering3->details))
                array_splice($processTempering3->details, $i + 2);
        }
        else
            $processTempering3->details = array();
    }

}
