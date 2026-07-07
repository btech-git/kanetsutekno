<?php

class DeliveryController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('deliveryCreate') || Yii::app()->user->checkAccess('deliveryEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionTransactionOrderList() {
        $transactionOrder = Search::bind(new OrderTransactionHeader('search'), isset($_GET['OrderTransactionHeader']) ? $_GET['OrderTransactionHeader'] : '');
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
//        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
//        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';

        $transactionOrderDataProvider = $transactionOrder->searchByDelivery();

        $transactionOrderDataProvider->criteria->with = array(
            'orderReceiveHeader:resetScope',
            'customerIdBilling:resetScope',
        );

//        $transactionOrderDataProvider->criteria->compare("saleOrder.cn_ordinal", $cnOrdinal);
//        $transactionOrderDataProvider->criteria->compare("saleOrder.cn_month", $cnMonth);
//        $transactionOrderDataProvider->criteria->compare("saleOrder.cn_year", $cnYear);
        $transactionOrderDataProvider->criteria->addCondition("customerIdBilling.company LIKE :company");
        $transactionOrderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";
        $transactionOrderDataProvider->criteria->order = 't.date DESC';

        $this->render('transactionOrderList', array(
            'transactionOrder' => $transactionOrder,
            'transactionOrderDataProvider' => $transactionOrderDataProvider,
            'customerCompany' => $customerCompany,
//            'cnOrdinal' => $cnOrdinal,
//            'cnMonth' => $cnMonth,
//            'cnYear' => $cnYear,
        ));
    }

    public function actionCreate($transactionOrderId) {
        $deliveryHeader = $this->instantiate(null);
        $deliveryHeader->header->order_transaction_header_id = $transactionOrderId;
        $deliveryHeader->header->date = date('Y-m-d');
        $deliveryHeader->header->admin_id = Yii::app()->user->id;
        $deliveryHeader->addDetailByOrderTransaction($transactionOrderId);
		
//        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
//        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';

//        $certificateHeader = Search::bind(new CertificateHeader('search'), isset($_GET['CertificateHeader']) ? $_GET['CertificateHeader'] : array());
//        $certificateHeaderDataProvider = $certificateHeader->searchByDeliveryDetail();
//
//        $certificateHeaderDataProvider->criteria->compare("certificateHeader.cn_ordinal", $cnOrdinal);
//        $certificateHeaderDataProvider->criteria->compare("certificateHeader.cn_month", $cnMonth);
//        $certificateHeaderDataProvider->criteria->compare("certificateHeader.cn_year", $cnYear);

        if (isset($_POST['Submit'])) {
            $this->loadState($deliveryHeader);

//            $deliveryHeader->header->cn_month = date('n', strtotime($deliveryHeader->header->date));
//            $deliveryHeader->header->cn_year = date('y', strtotime($deliveryHeader->header->date));
            $deliveryHeader->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($deliveryHeader->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($deliveryHeader->header->date)));
			
            if ($deliveryHeader->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $deliveryHeader->header->id));
        }

        $this->render('create', array(
            'deliveryHeader' => $deliveryHeader,
//            'certificateHeader' => $certificateHeader,
//            'certificateHeaderDataProvider' => $certificateHeaderDataProvider,
//            'cnOrdinal' => $cnOrdinal,
//            'cnMonth' => $cnMonth,
//            'cnYear' => $cnYear,
        ));
    }

    public function actionUpdate($id) {
        $deliveryHeader = $this->instantiate($id);

        if (isset($_POST['Submit']) ) {

            $this->loadState($deliveryHeader);
            
            if ($deliveryHeader->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $deliveryHeader->header->id));
        }

        $this->render('update', array(
            'deliveryHeader' => $deliveryHeader,
        ));
    }

    public function actionView($id) {
        $deliveryHeader = $this->loadModel($id);

        $this->render('view', array(
            'deliveryHeader' => $deliveryHeader,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $deliveryHeader = $this->loadModel($id);

        $this->render('memo', array(
            'deliveryHeader' => $deliveryHeader,
        ));
    }

    public function actionAdmin() {
        $deliveryHeader = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : array());
//        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
//        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
//        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $deliveryHeader->resetScope()->search();
        
        $dataProvider->criteria->with = array(
            'orderTransactionHeader:resetScope' => array(
                'with' => array(
                    'customerIdBilling:resetScope',
                    'customerIdShipping:resetScope',
                ),
            ),
        );

//        $dataProvider->criteria->compare("customerIdBilling.company", $customerCompany, true);
//        $dataProvider->criteria->compare("transactionOrder.cn_ordinal", $cnOrdinal);
//        $dataProvider->criteria->compare("transactionOrder.cn_month", $cnMonth);
//        $dataProvider->criteria->compare("transactionOrder.cn_year", $cnYear);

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
            'deliveryHeader' => $deliveryHeader,
            'dataProvider' => $dataProvider,
//            'customerCompany' => $customerCompany,
//            'cnOrdinal' => $cnOrdinal,
//            'cnMonth' => $cnMonth,
//            'cnYear' => $cnYear,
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
      
    public function actionAjaxHtmlAddCertificate($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $deliveryHeader = $this->instantiate($id);

            $this->loadState($deliveryHeader);

            if (isset($_POST['selectedIds'])) {
                $ids = array();
                $ids = $_POST['selectedIds'];

                foreach ($ids as $id) {
                    $deliveryHeader->addDetail($id);
                }
            } else if (isset($_POST['CertificateHeaderId']))
                $deliveryHeader->addDetail($_POST['CertificateHeaderId']);

            $this->renderPartial('_detail', array(
                'deliveryHeader' => $deliveryHeader,
            ));
        }
    }

    public function actionAjaxHtmlRemoveTransactionOrder($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $deliveryHeader = $this->instantiate($id);

            $this->loadState($deliveryHeader);

            $deliveryHeader->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'deliveryHeader' => $deliveryHeader,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $delivery = new Delivery(new DeliveryHeader(), array());
        else {
            $deliveryHeader = $this->loadModel($id);
            $delivery = new Delivery($deliveryHeader, $deliveryHeader->deliveryDetails);
        }

        return $delivery;
    }

    public function loadModel($id) {
        $model = DeliveryHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($delivery) {
        if (isset($_POST['DeliveryHeader'])) {
            $delivery->header->attributes = $_POST['DeliveryHeader'];
        }
        if (isset($_POST['DeliveryDetail'])) {
            foreach ($_POST['DeliveryDetail'] as $i => $item) {
                if (isset($delivery->details[$i]))
                    $delivery->details[$i]->attributes = $item;
                else {
                    $detail = new DeliveryDetail();
                    $detail->attributes = $item;
                    $delivery->details[] = $detail;
                }
            }
            if (count($_POST['DeliveryDetail']) < count($delivery->details))
                array_splice($delivery->details, $i + 1);
        }
        else
            $delivery->details = array();
    }
}
