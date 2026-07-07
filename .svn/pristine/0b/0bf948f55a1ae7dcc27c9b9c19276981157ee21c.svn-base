<?php

class ReceiveController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'memo'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'ajaxHtmlAddProduct'
                || $filterChain->action->id === 'ajaxHtmlRemoveProduct'
                || $filterChain->action->id === 'ajaxJsonPurchase') {
            if (!(Yii::app()->user->checkAccess('receiveCreate') || Yii::app()->user->checkAccess('receiveEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('receiveEdit')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionPurchaseOrderHeaderList() {
        $purchaseOrderHeader = Search::bind(new PurchaseOrderHeader('search'), isset($_GET['PurchaseOrderHeader']) ? $_GET['PurchaseOrderHeader'] : '');
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseOrderHeaderDataProvider = $purchaseOrderHeader->searchByReceive();
        
        $purchaseOrderHeaderDataProvider->criteria->with = array(
            'supplier:resetScope'
        );

        $purchaseOrderHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $purchaseOrderHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $purchaseOrderHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('purchaseOrderHeaderList', array(
            'purchaseOrderHeader' => $purchaseOrderHeader,
            'purchaseOrderHeaderDataProvider' => $purchaseOrderHeaderDataProvider,
            'supplierCompany' => $supplierCompany
        ));
    }

    public function actionCreate($purchaseOrderHeaderId) {
        $receive = $this->instantiate(null);
        $receive->header->admin_id = Yii::app()->user->id;
        $receive->header->purchase_order_header_id = $purchaseOrderHeaderId;
        $receive->addDetailByPurchase($purchaseOrderHeaderId);

        if (isset($_POST['Submit'])) {
            $this->loadState($receive);
            $receive->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($receive->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($receive->header->date)));

            if ($receive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $receive->header->id));
        }

        $this->render('create', array(
            'receive' => $receive,
        ));
    }

    public function actionUpdate($id) {
        $receive = $this->instantiate($id);

        if (isset($_POST['Submit'])) {
            $this->loadState($receive);
            if ($receive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $receive->header->id));
        }

        $this->render('update', array(
            'receive' => $receive,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->delete(Yii::app()->db)) {
                AccountJournal::model()->deleteAllByAttributes(array(
                    'transaction_number' => $model->header->getCodeNumber(ReceiveHeader::CN_CONSTANT),
                    'transaction_type' => AccountingJournalHelper::RECEIVE,
                ));
                
                $model->header->is_inactive = ActiveRecord::INACTIVE;
                $model->header->update(array('is_inactive'));

                foreach ($model->details as $detail) {
                    $detail->is_inactive = ActiveRecord::INACTIVE;
                    $detail->update(array('is_inactive'));
                }
                Yii::app()->user->setFlash('message', 'Delete Successful.');
            }

            else
                Yii::app()->user->setFlash('message', 'Delete Failed.');

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionView($id) {
        $receive = $this->loadModel($id);

        $supplier = $receive->purchaseOrderHeader->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('receive_header_id', $receive->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('ReceiveDetail', array(
                    'criteria' => $criteria,
                ));

        $detailsDataProvider->criteria->with = array(
            'purchaseOrderDetail:resetScope' => array(
                'with' => array(
                    'product:resetScope' => array(
                    ),
                )
            )
        );

        $this->render('view', array(
            'receive' => $receive,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $receive = $this->loadModel($id);
        $supplier = $receive->purchaseHeader->supplier;

        $this->render('memo', array(
            'receive' => $receive,
            'supplier' => $supplier,
        ));
    }

    public function actionAdmin() {
        $receive = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseOrderCnOrdinal = isset($_GET['PurchaseOrderCnOrdinal']) ? $_GET['PurchaseOrderCnOrdinal'] : '';
        $purchaseOrderCnMonth = isset($_GET['PurchaseOrderCnMonth']) ? $_GET['PurchaseOrderCnMonth'] : '';
        $purchaseOrderCnYear = isset($_GET['PurchaseOrderCnYear']) ? $_GET['PurchaseOrderCnYear'] : '';

        $dataProvider = $receive->search();
        //$dataProvider = ReceiveHeader::searchByPurchaseOrder($receive, $purchase);

        $dataProvider->criteria->with = array(
            'purchaseOrderHeader:resetScope' => array(
                'with' => array(
                    'supplier:resetScope',
                ),
            ),
        );

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'purchaseOrderHeaderId' => 'purchaseOrderHeader.id',
            'supplierCompanyName' => 'supplier.company',
        );

        $dataProvider->criteria->compare('purchaseOrderHeader.cn_ordinal', $purchaseOrderCnOrdinal);
        $dataProvider->criteria->compare('purchaseOrderHeader.cn_month', $purchaseOrderCnMonth);
        $dataProvider->criteria->compare('purchaseOrderHeader.cn_year', $purchaseOrderCnYear);
        $dataProvider->criteria->addCondition("supplier.company LIKE :company");
        $dataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }


        $this->render('admin', array(
            'receive' => $receive,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
            'purchaseOrderCnOrdinal' => $purchaseOrderCnOrdinal,
            'purchaseOrderCnMonth' => $purchaseOrderCnMonth,
            'purchaseOrderCnYear' => $purchaseOrderCnYear,
        ));
    }

    public function actionAjaxHtmlRemoveDetail($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            $receive->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'receive' => $receive,
                'error' => false,
            ));
        }
    }

    public function actionAjaxJsonPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            $purchaseHeader = PurchaseHeader::model()->findByPk($_POST['ReceiveHeader']['purchase_header_id']);

            $object = array(
                'purchase_order_header_code_number' => ($purchaseOrderHeader === null) ? '' : $purchaseOrderHeader->getCodeNumber(PurchaseOrderHeader::CN_CONSTANT),
                'purchase_order_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseOrderHeader, 'date')))),
                'supplier_company' => $purchaseHeader->supplier->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);

            $this->loadState($receive);

            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $receive->subTotalQuantity));


            echo CJSON::encode(array(
                'subTotal' => $subTotal,
            ));
        }
    }

    public function actionAjaxHtmlShowPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            if (isset($_POST['ReceiveHeader']['purchase_order_header_id']))
                $receive->addDetailByPurchase($_POST['ReceiveHeader']['purchase_order_header_id']);

            $this->renderPartial('_detail', array(
                'receive' => $receive,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $receive = new Receive(new ReceiveHeader(), array());
        else {
            $receiveHeader = $this->loadModel($id);
            $receive = new Receive($receiveHeader, $receiveHeader->receiveDetails);
        }

        return $receive;
    }

    public function loadModel($id) {
        $model = ReceiveHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$receive) {
        if (isset($_POST['ReceiveHeader'])) {
            $receive->header->attributes = $_POST['ReceiveHeader'];
        }

        if (isset($_POST['ReceiveDetail'])) {
            foreach ($_POST['ReceiveDetail'] as $i => $item) {
                if (isset($receive->details[$i]))
                    $receive->details[$i]->attributes = $item;
                else {
                    $detail = new ReceiveDetail();
                    $detail->attributes = $item;
                    $receive->details[] = $detail;
                }
            }
            if (count($_POST['ReceiveDetail']) < count($receive->details))
                array_splice($receive->details, $i + 1);
        }
        else
            $receive->details = array();
    }

}
