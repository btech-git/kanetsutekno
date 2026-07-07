<?php

class TransactionOrderController extends Controller {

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
            || $filterChain->action->id === 'memo'
        ) {
            if (!(Yii::app()->user->checkAccess('transactionOrderCreate') || Yii::app()->user->checkAccess('transactionOrderEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSaleOrderList() {
        $saleOrder = Search::bind(new SaleOrder('search'), isset($_GET['SaleOrder']) ? $_GET['SaleOrder'] : '');
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $saleOrderDataProvider = $saleOrder->search();

        $saleOrderDataProvider->criteria->with = array(
            'customer:resetScope',
            'processType:resetScope',
            'materialThickness:resetScope',
            'materialEquivalent:resetScope' => array(
                'with' => array(
                    'material:resetScope'
                ),
            ),
        );

        $saleOrderDataProvider->criteria->addCondition("customer.company LIKE :company");
        $saleOrderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $saleOrderDataProvider->criteria->order = 't.id DESC';

        $this->render('saleOrderList', array(
            'saleOrder' => $saleOrder,
            'saleOrderDataProvider' => $saleOrderDataProvider,
            'customerCompany' => $customerCompany
        ));
    }

    public function actionCreate($saleOrderId) {
        $transactionOrder = $this->instantiate(null);
        $saleOrder = SaleOrder::model()->findByPk($saleOrderId);
        
        $transactionOrder->header->sale_order_id = $saleOrderId;
        $transactionOrder->header->date = date('Y-m-d');
        $transactionOrder->header->admin_id = Yii::app()->user->id;
        $transactionOrder->header->is_tax = 1;
        $transactionOrder->header->customer_id_billing = $saleOrder->customer_id;
        $transactionOrder->header->customer_id_shipping = $saleOrder->customer_id;
        $transactionOrder->header->material_hardness = $saleOrder->material_hardness;
    
        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();

        if (isset($_POST['Submit'])) {
            $this->loadState($transactionOrder);

            $transactionOrder->generateCodeNumber(
                Yii::app()->dateFormatter->format('M', strtotime($transactionOrder->header->date)), 
                Yii::app()->dateFormatter->format('yy', strtotime($transactionOrder->header->date))
            );
			
            $transactionOrder->setUnitPrice1();
            $transactionOrder->setUnitPrice2();
            $transactionOrder->setUnitPrice3();
            $transactionOrder->setUnitPrice4();
            $transactionOrder->setUnitPrice5();
            $transactionOrder->setUnitPrice6();
            $transactionOrder->setUnitPrice7();
            
            $transactionOrder->setDiscount1();
            $transactionOrder->setDiscount2();
            $transactionOrder->setDiscount3();
            $transactionOrder->setDiscount4();
            $transactionOrder->setDiscount5();
            $transactionOrder->setDiscount6();
            $transactionOrder->setDiscount7();
            
            if ($transactionOrder->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $transactionOrder->header->id));
        }

        $this->render('create', array(
            'transactionOrder' => $transactionOrder,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $transactionOrder = $this->instantiate($id);

        if (isset($_POST['Submit']) ) {

            $this->loadState($transactionOrder);
            if ($transactionOrder->save(Yii::app()->db)) 
                    $this->redirect(array('view', 'id' => $transactionOrder->header->id));
        }

        $this->render('update', array(
            'transactionOrder' => $transactionOrder,
        ));
    }

    public function actionView($id) {
        $transactionOrder = $this->loadModel($id);

        $this->render('view', array(
            'transactionOrder' => $transactionOrder,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $transactionOrder = $this->loadModel($id);

        $this->render('memo', array(
            'transactionOrder' => $transactionOrder,
        ));
    }

    public function actionAdmin() {
        $transactionOrder = Search::bind(new TransactionOrder('search'), isset($_GET['TransactionOrder']) ? $_GET['TransactionOrder'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $transactionOrder->resetScope()->search();
        
        $dataProvider->criteria->with = array(
            'saleOrder:resetScope' => array(
                'with' => array(
                    'customer:resetScope'
                )
            )
        );

        $dataProvider->criteria->compare("customer.company", $customerCompany, true);
        $dataProvider->criteria->compare("saleOrder.cn_ordinal", $cnOrdinal);
        $dataProvider->criteria->compare("saleOrder.cn_month", $cnMonth);
        $dataProvider->criteria->compare("saleOrder.cn_year", $cnYear);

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
            'transactionOrder' => $transactionOrder,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'cnOrdinal' => $cnOrdinal,
            'cnMonth' => $cnMonth,
            'cnYear' => $cnYear,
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
      
    public function actionAjaxJsonCustomer($id, $saleOrderId) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['TransactionOrder']['customer_id_shipping'])) ? $_POST['TransactionOrder']['customer_id_shipping'] : '';

            $transactionOrder = $this->instantiate($id);
            $transactionOrder->header->sale_order_id = $saleOrderId;
            $this->loadState($transactionOrder);
            
            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_payment_term' => CHtml::value($customer, 'paymentTerm.name'),
                'customer_salesman' => CHtml::value($customer, 'employeeIdSalesman.name'),
                'pricing_type_1' => CHtml::activeDropDownList($transactionOrder->header, "customer_pricing_type_id_1", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $transactionOrder->header->customer_id_shipping
                )), 'id', 'processTypeName'), array(
                    'empty' => '-Pilih Tipe-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $transactionOrder->header->id, 
                            'saleOrderId' => $transactionOrder->header->sale_order_id
                        )),
                        'success' => 'function(data) {
                            $("#unit_price_1").html(data.unit_price_1);
                            $("#' . CHtml::activeId($transactionOrder->header, 'discount_1') . '").val(data.discount_1);
                            $("#total_1").html(data.total_1);
                            $("#sub_total").html(data.sub_total);
                            $("#grand_total").html(data.grand_total);
                            $("#tax_value").html(data.tax_value);
                        }',
                    )),
                ))
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonSaleProcessType($id, $saleOrderId) {
        if (Yii::app()->request->isAjaxRequest) {
            
            $transactionOrder = $this->instantiate($id);
            $transactionOrder->header->sale_order_id = $saleOrderId;
            $this->loadState($transactionOrder);
            
            $transactionOrder->setUnitPrice1();
            $transactionOrder->setUnitPrice2();
            $transactionOrder->setUnitPrice3();
            $transactionOrder->setUnitPrice4();
            $transactionOrder->setUnitPrice5();
            $transactionOrder->setUnitPrice6();
            $transactionOrder->setUnitPrice7();
            
            $transactionOrder->setDiscount1();
            $transactionOrder->setDiscount2();
            $transactionOrder->setDiscount3();
            $transactionOrder->setDiscount4();
            $transactionOrder->setDiscount5();
            $transactionOrder->setDiscount6();
            $transactionOrder->setDiscount7();
            
            echo CJSON::encode(array(
                'unit_price_1' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->unit_price_1)),
                'discount_1' => CHtml::encode($transactionOrder->header->discount_1),
                'total_1' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->total1)),
                'unit_price_2' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->unit_price_2)),
                'discount_2' => CHtml::encode($transactionOrder->header->discount_2),
                'total_2' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->total2)),
                'unit_price_3' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->unit_price_3)),
                'discount_3' => CHtml::encode($transactionOrder->header->discount_3),
                'total_3' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->total3)),
                'unit_price_4' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->unit_price_4)),
                'discount_4' => CHtml::encode($transactionOrder->header->discount_4),
                'total_4' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->total4)),
                'unit_price_5' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->unit_price_5)),
                'discount_5' => CHtml::encode($transactionOrder->header->discount_5),
                'total_5' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->total5)),
                'unit_price_6' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->unit_price_6)),
                'discount_6' => CHtml::encode($transactionOrder->header->discount_6),
                'total_6' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->total6)),
                'unit_price_7' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->unit_price_7)),
                'discount_7' => CHtml::encode($transactionOrder->header->discount_7),
                'total_7' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->total7)),
                'sub_total' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->subTotal)),
                'tax_value' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->taxValue)),
                'grand_total' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->grandTotal)),
            ));
        }
    }
    
    public function instantiate($id) {
        if (empty($id))
            $transactionOrder = new TransactionOrderComponent(new TransactionOrder());
        else {
            $transactionOrderOnly = $this->loadModel($id);
            $transactionOrder = new TransactionOrderComponent($transactionOrderOnly);
        }

        return $transactionOrder;
    }

    public function loadModel($id) {
        $model = TransactionOrder::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($transactionOrder) {
        if (isset($_POST['TransactionOrder'])) {
            $transactionOrder->header->attributes = $_POST['TransactionOrder'];
        }
    }
    
}
