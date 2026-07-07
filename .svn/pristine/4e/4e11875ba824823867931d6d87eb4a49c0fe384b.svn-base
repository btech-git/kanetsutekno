<?php

class WorkOrderController extends Controller {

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
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSaleOrderList() {
        $saleOrder = Search::bind(new SaleOrder('search'), isset($_GET['SaleOrder']) ? $_GET['SaleOrder'] : '');
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $saleOrderDataProvider = $saleOrder->searchByWorkOrder();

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
        $workOrder = $this->instantiate(null);
        $workOrder->header->sale_order_id = $saleOrderId;
		$workOrder->header->date = date('Y-m-d');
		$workOrder->header->admin_id = Yii::app()->user->id;
		
        if (isset($_POST['Submit'])) {
            $this->loadState($workOrder);

            $workOrder->generateCodeNumber(
                Yii::app()->dateFormatter->format('M', strtotime($workOrder->header->date)), 
                Yii::app()->dateFormatter->format('yy', strtotime($workOrder->header->date))
            );
//            $workOrder->header->cn_month = date('n', strtotime($workOrder->header->date));
//            $workOrder->header->cn_year = date('y', strtotime($workOrder->header->date));
			
            if ($workOrder->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $workOrder->header->id));
        }

        $this->render('create', array(
            'workOrder' => $workOrder,
        ));
    }

    public function actionUpdate($id) {
        $workOrder = $this->instantiate($id);

        if (isset($_POST['Submit']) ) {

            $this->loadState($workOrder);
            if ($workOrder->save(Yii::app()->db)) 
                    $this->redirect(array('view', 'id' => $workOrder->header->id));
        }

        $this->render('update', array(
            'workOrder' => $workOrder,
        ));
    }

    public function actionView($id) {
        $workOrder = $this->loadModel($id);

        $this->render('view', array(
            'workOrder' => $workOrder,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $workOrder = $this->loadModel($id);

        $this->render('memo', array(
            'workOrder' => $workOrder,
        ));
    }

    public function actionAdmin() {
        $workOrder = Search::bind(new WorkOrderHeader('search'), isset($_GET['WorkOrderHeader']) ? $_GET['WorkOrderHeader'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';

        $dataProvider = $workOrder->resetScope()->search();
        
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

        $dataProvider->criteria->compare('t.is_inactive', 0);
        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'workOrder' => $workOrder,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'cnOrdinal' => $cnOrdinal,
            'cnMonth' => $cnMonth,
            'cnYear' => $cnYear,
        ));
    }

    public function actionProductionStatus() {
        $workOrder = Search::bind(new WorkOrderHeader('search'), isset($_GET['WorkOrderHeader']) ? $_GET['WorkOrderHeader'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $deliveryReference = isset($_GET['DeliveryReference']) ? $_GET['DeliveryReference'] : '';
        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        $dataProvider = $workOrder->resetScope()->search();
        
        $dataProvider->criteria->with = array(
            'saleOrder:resetScope' => array(
                'with' => array(
                    'customer:resetScope'
                )
            )
        );

        $dataProvider->criteria->compare("customer.company", $customerCompany, true);
        $dataProvider->criteria->compare("saleOrder.delivery_number_reference", $deliveryReference, true);
        $dataProvider->criteria->compare("saleOrder.cn_ordinal", $cnOrdinal);
        $dataProvider->criteria->compare("saleOrder.cn_month", $cnMonth);
        $dataProvider->criteria->compare("saleOrder.cn_year", $cnYear);

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->compare('t.is_inactive', 0);
        $dataProvider->criteria->order = 't.date DESC';

        $this->render('productionStatus', array(
            'workOrder' => $workOrder,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'deliveryReference' => $deliveryReference,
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
    
    public function actionAjaxJsonMaterialHardness($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);

            $this->loadState($saleOrder);

            $tempering_1 = CHtml::encode(CHtml::value($saleOrder->header, 'materialHardness.tempering_1'));
            $tempering_2 = CHtml::encode(CHtml::value($saleOrder->header, 'materialHardness.tempering_2'));


            echo CJSON::encode(array(
                'tempering_1' => $tempering_1,
                'tempering_2' => $tempering_2,
            ));
        }
    }

    public function actionAjaxJsonNitridingDepth($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $workOrder = $this->instantiate($id);
            $this->loadState($workOrder);

            $preheating_temperature = CHtml::value($workOrder->header, 'nitridingDepth.preheating_temperature') . ' &#8451;';
            $preheating_time = CHtml::value($workOrder->header, 'nitridingDepth.preheating_time') . ' hr';
            $preheating_nitrogen = CHtml::value($workOrder->header, 'nitridingDepth.preheating_nitrogen') . ' 1/mm';
            $preheating_carbon_dioxide = CHtml::value($workOrder->header, 'nitridingDepth.preheating_carbon_dioxide') . ' 1/mm';
            $preheating_ammonia = CHtml::value($workOrder->header, 'nitridingDepth.preheating_ammonia') . ' 1/mm';

            $purging_beginning_temperature = CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_temperature') . ' &#8451;';
            $purging_beginning_time = CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_time') . ' hr';
            $purging_beginning_nitrogen = CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_nitrogen') . ' 1/mm';
            $purging_beginning_carbon_dioxide = CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_carbon_dioxide') . ' 1/mm';
            $purging_beginning_ammonia = CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_ammonia') . ' 1/mm';

            $nitriding_beginning_temperature = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_temperature') . ' &#8451;';
            $nitriding_beginning_time = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_time') . ' hr';
            $nitriding_beginning_nitrogen = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_nitrogen') . ' 1/mm';
            $nitriding_beginning_carbon_dioxide = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_carbon_dioxide') . ' 1/mm';
            $nitriding_beginning_ammonia = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_ammonia') . ' 1/mm';

            $diffusion_temperature = CHtml::value($workOrder->header, 'nitridingDepth.diffusion_temperature') . ' &#8451;';
            $diffusion_time = CHtml::value($workOrder->header, 'nitridingDepth.diffusion_time') . ' hr';
            $diffusion_nitrogen = CHtml::value($workOrder->header, 'nitridingDepth.diffusion_nitrogen') . ' 1/mm';
            $diffusion_carbon_dioxide = CHtml::value($workOrder->header, 'nitridingDepth.diffusion_carbon_dioxide') . ' 1/mm';
            $diffusiong_ammonia = CHtml::value($workOrder->header, 'nitridingDepth.diffusiong_ammonia') . ' 1/mm';

            $nitriding_ending_temperature = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_temperature') . ' &#8451;';
            $nitriding_ending_time = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_time') . ' hr';
            $nitriding_ending_nitrogen = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_nitrogen') . ' 1/mm';
            $nitriding_ending_carbon_dioxide = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_carbon_dioxide') . ' 1/mm';
            $nitriding_ending_ammonia = CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_ammonia') . ' 1/mm';

            $purging_ending_temperature = CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_temperature') . ' &#8451;';
            $purging_ending_time = CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_time') . ' hr';
            $purging_ending_nitrogen = CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_nitrogen') . ' 1/mm';
            $purging_ending_carbon_dioxide = CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_carbon_dioxide') . ' 1/mm';
            $purging_ending_ammonia = CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_ammonia') . ' 1/mm';

            $cooling_temperature = CHtml::value($workOrder->header, 'nitridingDepth.cooling_temperature') . ' &#8451;';
            $cooling_time = CHtml::value($workOrder->header, 'nitridingDepth.cooling_time') . ' hr';
            $cooling_nitrogen = CHtml::value($workOrder->header, 'nitridingDepth.cooling_nitrogen') . ' 1/mm';
            $cooling_carbon_dioxide = CHtml::value($workOrder->header, 'nitridingDepth.cooling_carbon_dioxide') . ' 1/mm';
            $cooling_ammonia = CHtml::value($workOrder->header, 'nitridingDepth.cooling_ammonia') . ' 1/mm';

            echo CJSON::encode(array(
                'preheating_temperature' => $preheating_temperature,
                'preheating_time' => $preheating_time,
                'preheating_nitrogen' => $preheating_nitrogen,
                'preheating_carbon_dioxide' => $preheating_carbon_dioxide,
                'preheating_ammonia' => $preheating_ammonia,
                'purging_beginning_temperature' => $purging_beginning_temperature,
                'purging_beginning_time' => $preheating_time,
                'purging_beginning_nitrogen' => $purging_beginning_nitrogen,
                'purging_beginning_carbon_dioxide' => $purging_beginning_carbon_dioxide,
                'purging_beginning_ammonia' => $purging_beginning_ammonia,
                'nitriding_beginning_temperature' => $nitriding_beginning_temperature,
                'nitriding_beginning_time' => $nitriding_beginning_time,
                'nitriding_beginning_nitrogen' => $nitriding_beginning_nitrogen,
                'nitriding_beginning_carbon_dioxide' => $nitriding_beginning_carbon_dioxide,
                'nitriding_beginning_ammonia' => $nitriding_beginning_ammonia,
                'diffusion_temperature' => $diffusion_temperature,
                'diffusion_time' => $diffusion_time,
                'diffusion_nitrogen' => $diffusion_nitrogen,
                'diffusion_carbon_dioxide' => $diffusion_carbon_dioxide,
                'diffusiong_ammonia' => $diffusiong_ammonia,
                'nitriding_ending_temperature' => $nitriding_ending_temperature,
                'nitriding_ending_time' => $nitriding_ending_time,
                'nitriding_ending_nitrogen' => $nitriding_ending_nitrogen,
                'nitriding_ending_carbon_dioxide' => $nitriding_ending_carbon_dioxide,
                'nitriding_ending_ammonia' => $nitriding_ending_ammonia,
                'purging_ending_temperature' => $purging_ending_temperature,
                'purging_ending_time' => $purging_ending_time,
                'purging_ending_nitrogen' => $purging_ending_nitrogen,
                'purging_ending_carbon_dioxide' => $purging_ending_carbon_dioxide,
                'purging_ending_ammonia' => $purging_ending_ammonia,
                'cooling_temperature' => $cooling_temperature,
                'cooling_time' => $cooling_time,
                'cooling_nitrogen' => $cooling_nitrogen,
                'cooling_carbon_dioxide' => $cooling_carbon_dioxide,
                'cooling_ammonia' => $cooling_ammonia,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $workOrder = new WorkOrder(new WorkOrderHeader());
        else {
            $workOrderHeader = $this->loadModel($id);
            $workOrder = new WorkOrder($workOrderHeader);
        }

        return $workOrder;
    }

    public function loadModel($id) {
        $model = WorkOrderHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($workOrder) {
        if (isset($_POST['WorkOrderHeader'])) {
            $workOrder->header->attributes = $_POST['WorkOrderHeader'];
        }
      
    }


}
