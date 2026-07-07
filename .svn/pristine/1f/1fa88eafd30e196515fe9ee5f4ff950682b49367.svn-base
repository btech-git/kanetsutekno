<?php

class SaleInvoiceController extends Controller {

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
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

     public function actionDeliveryHeaderList() {
        $deliveryHeader = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : '');
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $saleOrderCnOrdinal = isset($_GET['SaleOrderCnOrdinal']) ? $_GET['SaleOrderCnOrdinal'] : '';
        $saleOrderCnMonth = isset($_GET['SaleOrderCnMonth']) ? $_GET['SaleOrderCnMonth'] : '';
        $saleOrderCnYear = isset($_GET['SaleOrderCnYear']) ? $_GET['SaleOrderCnYear'] : '';
        
        $deliveryHeaderDataProvider = $deliveryHeader->searchBySaleInvoice();
        $deliveryHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('deliveryHeaderList', array(
            'deliveryHeader' => $deliveryHeader,
            'deliveryHeaderDataProvider' => $deliveryHeaderDataProvider,
            'customerCompany' => $customerCompany,
            'saleOrderCnOrdinal' => $saleOrderCnOrdinal,
            'saleOrderCnMonth' => $saleOrderCnMonth,
            'saleOrderCnYear' => $saleOrderCnYear,
        ));
    }

    public function actionCreate($deliveryHeaderId) {
        $saleInvoice = $this->instantiate(null);
        $deliveryHeader = DeliveryHeader::model()->findByPk($deliveryHeaderId);
        
        $saleInvoice->header->delivery_header_id = $deliveryHeaderId;
        $saleInvoice->header->customer_id = $deliveryHeader->orderTransactionHeader->customer_id_billing;
        $saleInvoice->header->date = date('Y-m-d');
        $saleInvoice->header->admin_id = Yii::app()->user->id;
        $saleInvoice->header->discount = $deliveryHeader->orderTransactionHeader->discount;
        $saleInvoice->header->is_tax = $deliveryHeader->orderTransactionHeader->is_tax;
        $saleInvoice->header->employee_id_salesman = $deliveryHeader->orderTransactionHeader->customerIdBilling->employee_id_salesman;
        $saleInvoice->header->tax_invoice_constant = '1';

        $saleInvoice->addDetails($deliveryHeaderId);
        
        if (isset($_POST['Submit'])) {
            $this->loadState($saleInvoice);

//            $saleInvoice->header->cn_month = date('n', strtotime($saleInvoice->header->date));
//            $saleInvoice->header->cn_year = date('y', strtotime($saleInvoice->header->date));
            $saleInvoice->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($saleInvoice->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($saleInvoice->header->date)));          

            if ($saleInvoice->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleInvoice->header->id));
        }

        $this->render('create', array(
            'saleInvoice' => $saleInvoice,
            'deliveryHeader' => $deliveryHeader,
        ));
    }

    public function actionUpdate($id) {
        $saleInvoice = $this->instantiate($id);
        $deliveryHeader = $saleInvoice->header->delivery_header_id;

        if (isset($_POST['Submit']) ) {

            $this->loadState($saleInvoice);
            if ($saleInvoice->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $saleInvoice->header->id));
        }

        $this->render('update', array(
            'saleInvoice' => $saleInvoice,
            'deliveryHeader' => $deliveryHeader,
        ));
    }

    public function actionView($id) {
        $saleInvoice = $this->loadModel($id);

        $customer = $saleInvoice->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_invoice_header_id', $saleInvoice->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('SaleInvoiceDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($saleInvoice->saleInvoiceDetails),
            ),
        ));

        $this->render('view', array(
            'saleInvoice' => $saleInvoice,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $saleInvoice = $this->loadModel($id);

        $this->render('memo', array(
            'saleInvoice' => $saleInvoice,
        ));
    }

    public function actionAdmin() {
        $saleInvoice = Search::bind(new SaleInvoiceHeader('search'), isset($_GET['SaleInvoiceHeader']) ? $_GET['SaleInvoiceHeader'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleInvoice->search();
        
        $dataProvider->criteria->with = array(
            'customer:resetScope',
            'employeeIdSalesman:resetScope',
            'deliveryHeader',
        );

        $dataProvider->criteria->compare("customer.company", $customerCompany, true);

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->compare('t.is_inactive', 0);
        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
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

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);
            $deliveryTransactionId = isset($_POST['DeliveryTransactionId']) ? $_POST['DeliveryTransactionId'] : '';

            $saleInvoice->addDetail($deliveryTransactionId);

            $saleInvoice->setDetailFields();

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);

            $this->loadState($saleInvoice);

            $saleInvoice->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
                'error' => false,
            ));
        }
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['SaleInvoiceHeader']['customer_id'])) ? $_POST['SaleInvoiceHeader']['customer_id'] : '';

            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_salesman' => CHtml::value($customer, 'employeeIdSalesman.name'),
                'customer_suspension' => CHtml::value($customer, 'suspensionStatus'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);

            $this->loadState($saleInvoice);
            $saleInvoice->setDetailFields();

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->details[$index]->getTotal()));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getSubTotal()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'total' => $total,
                'subTotal' => $subTotal,
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
            ));
        }
    }

    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $saleInvoice = new SaleInvoice(new SaleInvoiceHeader(), array());
        else {
            $saleInvoiceHeader = $this->loadModel($id);
            $saleInvoice = new SaleInvoice($saleInvoiceHeader, $saleInvoiceHeader->saleInvoiceDetails);
        }

        return $saleInvoice;
    }

    public function loadModel($id) {
        $model = SaleInvoiceHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState(&$saleInvoice) {
        if (isset($_POST["SaleInvoiceHeader"])) {
            $saleInvoice->header->attributes = $_POST["SaleInvoiceHeader"];
        }

        if (isset($_POST["SaleInvoiceDetail"])) {
            foreach ($_POST["SaleInvoiceDetail"] as $i => $item) {
                if (isset($saleInvoice->details[$i])) {
                    $saleInvoice->details[$i]->attributes = $item;
                } else {
                    $detail = new SaleInvoiceDetail();
                    $detail->attributes = $item;
                    $saleInvoice->details[] = $detail;
                }
            }
            if (count($_POST["SaleInvoiceDetail"]) < count($saleInvoice->details))
                array_splice($saleInvoice->details, $i + 1);
        }
        else
            $saleInvoice->details = array();
    }
}
