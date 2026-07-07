<?php

class PurchaseOrderController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('purchaseOrderCreate') || Yii::app()->user->checkAccess('purchaseOrderEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $purchaseOrder = $this->instantiate(null);
        $purchaseOrder->header->admin_id = Yii::app()->user->id;
        $purchaseOrder->header->is_tax = 1;

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();


        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseOrder);
            $purchaseOrder->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($purchaseOrder->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($purchaseOrder->header->date)));

            if ($purchaseOrder->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchaseOrder->header->id));
        }

        $this->render('create', array(
            'purchaseOrder' => $purchaseOrder,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'supplier' => $supplier,
            'supplierDataProvider' => $supplierDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $purchaseOrder = $this->instantiate($id);

        //update filter if one of product, color or category is selected
//        $day = Yii::app()->dateFormatter->format('dd', strtotime($purchase->header->date));
//        $month = Yii::app()->dateFormatter->format('MM', strtotime($purchase->header->date));
//        $year = Yii::app()->dateFormatter->format('y', strtotime($purchase->header->date));

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();

        $details = array();
        foreach ($purchaseOrder->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $purchaseOrder->details = $details;

        if (isset($_POST['Submit'])) {

            $this->loadState($purchaseOrder);
            $purchaseOrder->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($purchaseOrder->header->date));
            $purchaseOrder->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($purchaseOrder->header->date));

            if ($purchaseOrder->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchaseOrder->header->id));
        }

        $this->render('update', array(
            'purchaseOrder' => $purchaseOrder,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'supplier' => $supplier,
            'supplierDataProvider' => $supplierDataProvider,
        ));
    }

    public function actionView($id) {
        $purchaseOrder = $this->loadModel($id);

        $supplier = $purchaseOrder->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_order_header_id', $purchaseOrder->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('PurchaseOrderDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => count($purchaseOrder->purchaseOrderDetails),
                    ),
                ));

//        if (isset($_POST['Submit']) && (int) $purchase->is_approved !== 1) {
//            $purchase->is_approved = 1;
//            $purchase->admin_id_approval =  Yii::app()->user->id;
//            $purchase->date_approval = date('Y-m-d');
//            if ($purchase->save())
//                Yii::app()->user->setFlash('confirm', 'Your Purchase has been confirmed!!!');
//            else
//                Yii::app()->user->setFlash('confirm', 'Purchase failed to confirmed!!!');
//
//            $this->refresh();
//        }

        $this->render('view', array(
            'purchaseOrder' => $purchaseOrder,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $purchaseOrder = $this->loadModel($id);

        $this->render('memo', array(
            'purchaseOrder' => $purchaseOrder,
        ));
    }

    public function actionAdmin() {
        $purchaseOrder = Search::bind(new PurchaseOrderHeader('search'), isset($_GET['PurchaseOrderHeader']) ? $_GET['PurchaseOrderHeader'] : array());
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $purchaseOrder->search();
        $dataProvider->criteria->with = array('supplier:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $supplierCompany = (isset($_GET['PurchaseOrderHeader']['supplierCompany'])) ? $_GET['PurchaseOrderHeader']['supplierCompany'] : '';
        if (!empty($supplierCompany)) {
            $dataProvider->criteria->with = array('supplier:resetScope');
            $dataProvider->criteria->compare('supplier.id', $supplierCompany);
        }

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'purchaseOrder' => $purchaseOrder,
            'dataProvider' => $dataProvider,
            'date' => $date,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->header->purchaseOrderReturnHeaders != NULL) {
                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
            } else {

                $model->header->is_inactive = ActiveRecord::INACTIVE;
                $model->header->update(array('is_inactive'));

                foreach ($model->details as $detail) {
                    $detail->is_inactive = ActiveRecord::INACTIVE;
                    $detail->update(array('is_inactive'));
                }
            }
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonSupplier($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $supplierId = (isset($_POST['PurchaseOrderHeader']['supplier_id'])) ? $_POST['PurchaseOrderHeader']['supplier_id'] : '';

            $supplier = Supplier::model()->findByPk($supplierId);

            $object = array(
                'supplier_id' => CHtml::value($supplier, 'id'),
                'supplier_name' => CHtml::value($supplier, 'name'),
                'supplier_company' => CHtml::value($supplier, 'company'),
                'supplier_address' => CHtml::value($supplier, 'address'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseOrder = $this->instantiate($id);

            $this->loadState($purchaseOrder);

            $unitPrice = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseOrder->details[$index], 'unit_price')));
            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseOrder->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->subTotal));
            $subTotalQuantity = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseOrder->subTotalQuantity));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getCalculatedTax()));
            $incomeTaxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getCalculatedIncomeTax()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getGrandTotal()));

            echo CJSON::encode(array(
                'unitPrice' => $unitPrice,
                'total' => $total,
                'subTotal' => $subTotal,
                'subTotalQuantity' => $subTotalQuantity,
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'incomeTaxValue' => $incomeTaxValue,
            ));
        }
    }

    public function actionAjaxJsonTaxTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseOrder = $this->instantiate($id);

            $this->loadState($purchaseOrder);

            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getCalculatedTax()));
            $incomeTaxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getCalculatedIncomeTax()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getGrandTotal()));

            echo CJSON::encode(array(
                'incomeTaxValue' => $incomeTaxValue,
                'taxValue' => $taxValue,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseOrder = $this->instantiate($id);

            $this->loadState($purchaseOrder);

            if (isset($_POST['selectedIds'])) {
                $ids = array();
                $ids = $_POST['selectedIds'];

                foreach ($ids as $id) {
                    $purchaseOrder->addDetail($id);
                }
            } else if (isset($_POST['ProductId']))
                $purchaseOrder->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'purchaseOrder' => $purchaseOrder,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseOrder = $this->instantiate($id);

            $this->loadState($purchaseOrder);

            $purchaseOrder->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchaseOrder' => $purchaseOrder,
            ));
        }
    }

    public function actionAjaxHtmlUpdateProducts($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseOrder = $this->instantiate($id);

            $this->loadState($purchaseOrder);

            $this->renderPartial('_detail', array(
                'purchaseOrder' => $purchaseOrder,
            ));
        }
    }

//    public function actionAjaxJsonDiscountValue($id) {
//        if (Yii::app()->request->isAjaxRequest) {
//            $purchaseOrder = $this->instantiate($id);
//
//            $this->loadState($purchaseOrder);
//
//            $purchaseOrder->header->discount_value = $purchase->getSubTotal() * $purchaseOrder->header->discount_percentage / 100;
//
//            $discountValue = CHtml::activeTextField($purchaseOrder->header, "discount_value", array('size' => 10, 'maxLength' => 20,
//                'onchange' => CHtml::ajax(array(
//                    'type' => 'POST',
//                    'dataType' => 'JSON',
//                    'url' => CController::createUrl('ajaxJsonDiscountPercentage', array('id' => $purchaseOrder->header->id)),
//                    'success' => 'function(data) {
//                        $("#discountPercentage").html(data.discountPercentage);
//                        $("#taxValue").html(data.taxValue);
//                        $("#grand_total").html(data.grandTotal);
//                    }',
//                )),
//            ));
//
//            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getGrandTotal()));
//            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getCalculatedTax()));
//
//            echo CJSON::encode(array(
//                'grandTotal' => $grandTotal,
//                'taxValue' => $taxValue,
//                'discountValue' => $discountValue,
//            ));
//        }
//    }

//    public function actionAjaxJsonDiscountPercentage($id) {
//        if (Yii::app()->request->isAjaxRequest) {
//            $purchaseOrder = $this->instantiate($id);
//            $this->loadState($purchase);
//
//            $purchaseOrder->header->discount_percentage = $purchaseOrder->header->discount_value / $purchaseOrder->getSubTotal() * 100;
//
//            $discountPercentage = CHtml::activeTextField($purchaseOrder->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
//                'onchange' => CHtml::ajax(array(
//                    'type' => 'POST',
//                    'dataType' => 'JSON',
//                    'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $purchase->header->id)),
//                    'success' => 'function(data) {
//                        $("#discountValue").html(data.discountValue);
//                        $("#taxValue").html(data.taxValue);
//                        $("#grand_total").html(data.grandTotal);
//                    }',
//                )),
//            ));
//
//            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getGrandTotal()));
//            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseOrder->getCalculatedTax()));
//
//            echo CJSON::encode(array(
//                'grandTotal' => $grandTotal,
//                'taxValue' => $taxValue,
//                'discountPercentage' => $discountPercentage,
//            ));
//        }
//    }
//
//    public function actionAjaxJsonDownPaymentValue($id) {
//        if (Yii::app()->request->isAjaxRequest) {
//            $purchaseOrder = $this->instantiate($id);
//
//            $this->loadState($purchaseOrder);
//
//            $purchaseOrder->header->downpayment_value = $purchase->getGrandTotal() * $purchaseOrder->header->downpayment_percentage / 100;
//
//            $downPaymentValue = CHtml::activeTextField($purchase->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
//                'onchange' => CHtml::ajax(array(
//                    'type' => 'POST',
//                    'dataType' => 'JSON',
//                    'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $purchaseOrder->header->id)),
//                    'success' => 'function(data) {
//                        $("#downPaymentPecentage").html(data.downPaymentPecentage);
//                    }',
//                )),
//            ));
//            echo CJSON::encode(array(
//                'downPaymentValue' => $downPaymentValue,
//            ));
//        }
//    }
//
//    public function actionAjaxJsonDownPaymentPercentage($id) {
//        if (Yii::app()->request->isAjaxRequest) {
//            $purchaseOrder = $this->instantiate($id);
//            $this->loadState($purchase);
//
//            $purchaseOrder->header->downpayment_percentage = $purchaseOrder->header->downpayment_value / $purchaseOrder->getGrandTotal() * 100;
//
//            $downPaymentPercentage = CHtml::activeTextField($purchaseOrder->header, "downpayment_percentage", array('size' => 1, 'maxLength' => 20,
//                'onchange' => CHtml::ajax(array(
//                    'type' => 'POST',
//                    'dataType' => 'JSON',
//                    'url' => CController::createUrl('ajaxJsonDownPayemtnValue', array('id' => $purchase->header->id)),
//                    'success' => 'function(data) {
//                        $("#downPaymentValue").html(data.downPaymentValue);
//                    }',
//                )),
//            ));
//
//            echo CJSON::encode(array(
//                'downPaymentPercentage' => $downPaymentPercentage,
//            ));
//        }
//    }
    
    public function instantiate($id) {
        if (empty($id))
            $purchaseOrder = new PurchaseOrder(new PurchaseOrderHeader(), array());
        else {
            $purchaseOrderHeader = $this->loadModel($id);
            $purchaseOrder = new PurchaseOrder($purchaseOrderHeader, $purchaseOrderHeader->purchaseOrderDetails);
        }

        return $purchaseOrder;
    }

    public function loadModel($id) {
        $model = PurchaseOrderHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($purchaseOrder) {
        if (isset($_POST['PurchaseOrderHeader'])) {
            $purchaseOrder->header->attributes = $_POST['PurchaseOrderHeader'];
        }
        if (isset($_POST['PurchaseOrderDetail'])) {
            foreach ($_POST['PurchaseOrderDetail'] as $i => $item) {
                if (isset($purchaseOrder->details[$i]))
                    $purchaseOrder->details[$i]->attributes = $item;
                else {
                    $detail = new PurchaseOrderDetail();
                    $detail->attributes = $item;
                    $purchaseOrder->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseOrderDetail']) < count($purchaseOrder->details))
                array_splice($purchaseOrder->details, $i + 1);
        }
        else
            $purchaseOrder->details = array();
    }
}
