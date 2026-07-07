<?php

class ProcessTempering1Controller extends Controller {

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
        $processTempering1 = $this->instantiate(null);
        $processTempering1->header->admin_id = Yii::app()->user->id;
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $workOrderHeader = Search::bind(new WorkOrderHeader('search'), isset($_GET["WorkOrderHeader"]) ? $_GET["WorkOrderHeader"] : array());
        $workOrderHeaderDataProvider = $workOrderHeader->searchByProcessTempering1();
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
            $this->loadState($processTempering1);

            $processTempering1->header->cn_month = date('n', strtotime($processTempering1->header->date));
            $processTempering1->header->cn_year = date('y', strtotime($processTempering1->header->date));

            if ($processTempering1->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $processTempering1->header->id));
        }

        $this->render('create', array(
            'processTempering1' => $processTempering1,
            'workOrderHeader' => $workOrderHeader,
            'workOrderHeaderDataProvider' => $workOrderHeaderDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionUpdate($id) {
        $processTempering1 = $this->instantiate($id);

        if (isset($_POST['Submit']) ) {

            $this->loadState($processTempering1);
            if ($processTempering1->save(Yii::app()->db)) 
                    $this->redirect(array('view', 'id' => $processTempering1->header->id));
        }

        $this->render('update', array(
            'processTempering1' => $processTempering1,
        ));
    }

    public function actionView($id) {
        $processTempering1 = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('process_tempering_1_header_id', $processTempering1->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('ProcessTempering1Detail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($processTempering1->processTempering1Details),
            ),
        ));

        $this->render('view', array(
            'processTempering1' => $processTempering1,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

//    public function actionMemo($id) {
//        $this->layout = '//layouts/memo';
//        $processTempering1 = $this->loadModel($id);
//
//        $this->render('memo', array(
//            'batchProcess' => $processTempering1,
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
            $processTempering1 = $this->instantiate($id);
            $this->loadState($processTempering1);
            
            if (isset($_POST['selectedIds'])) {
                $ids = array();
                $ids = $_POST['selectedIds'];

                foreach ($ids as $id) {
                    $processTempering1->addDetail($id);
                }
            }
            
            $this->renderPartial('_detail', array(
                'processTempering1' => $processTempering1
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $processTempering1 = $this->instantiate($id);

            $this->loadState($processTempering1);

            $processTempering1->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'processTempering1' => $processTempering1,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $processTempering1 = new ProcessTempering1(new ProcessTempering1Header(), array());
        else {
            $processTempering1Header = $this->loadModel($id);
            $processTempering1 = new ProcessTempering1($processTempering1Header, $processTempering1Header->processTempering1Details);
        }

        return $processTempering1;
    }

    public function loadModel($id) {
        $model = ProcessTempering1Header::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState(&$processTempering1) {
        if (isset($_POST["ProcessTempering1Header"])) {
            $processTempering1->header->attributes = $_POST["ProcessTempering1Header"];
        }

        if (isset($_POST["ProcessTempering1Detail"])) {
            foreach ($_POST["ProcessTempering1Detail"] as $i => $item) {
                if (isset($processTempering1->details[$i])) {
                    $processTempering1->details[$i]->attributes = $item;
                } else {
                    $detail = new ProcessTempering1Detail();
                    $detail->attributes = $item;
                    $processTempering1->details[] = $detail;
                }
            }
            if (count($_POST["ProcessTempering1Detail"]) < count($processTempering1->details))
                array_splice($processTempering1->details, $i + 1);
        }
        else
            $processTempering1->details = array();
    }

}
