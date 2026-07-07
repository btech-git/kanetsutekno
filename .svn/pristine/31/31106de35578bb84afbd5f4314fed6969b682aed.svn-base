<?php

class OrderReceiveController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('orderReceiveCreate') || Yii::app()->user->checkAccess('orderReceiveEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $orderReceive = $this->instantiate(null);
        $orderReceive->header->admin_id = Yii::app()->user->id;
        $orderReceive->header->date = date('Y-m-d');

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();


        if (isset($_POST['Submit'])) {
            $this->loadState($orderReceive);
            
            if ($orderReceive->header->isNewRecord)
                $orderReceive->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($orderReceive->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($orderReceive->header->date)));

            if ($orderReceive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $orderReceive->header->id));
        }

        $this->render('create', array(
            'orderReceive' => $orderReceive,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $orderReceive = $this->instantiate($id);

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();

        $details = array();
        foreach ($orderReceive->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $orderReceive->details = $details;

        if (isset($_POST['Submit'])) {

            $this->loadState($orderReceive);

            if ($orderReceive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $orderReceive->header->id));
        }

        $this->render('update', array(
            'orderReceive' => $orderReceive,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionView($id) {
        $orderReceive = $this->loadModel($id);

        $customer = $orderReceive->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('order_receive_header_id', $orderReceive->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('OrderReceiveDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($orderReceive->orderReceiveDetails),
            ),
        ));
        
        $this->render('view', array(
            'orderReceive' => $orderReceive,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $orderReceive = $this->loadModel($id);

        $this->render('memo', array(
            'orderReceive' => $orderReceive,
        ));
    }

    public function actionAdmin() {
        $orderReceive = Search::bind(new OrderReceiveHeader('search'), isset($_GET['OrderReceiveHeader']) ? $_GET['OrderReceiveHeader'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $orderReceive->search();
        $dataProvider->criteria->with = array('customer:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        if (!empty($customerCompany)) 
            $dataProvider->criteria->compare("customer.company", $customerCompany, true);

        $dataProvider->criteria->compare('t.is_inactive', 0);
		$dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'orderReceive' => $orderReceive,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->header->saleOrders != NULL) {
                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
            } else {
                foreach ($model->details as $detail) 
                    $detail->delete();
                
                $model->header->delete();
            }
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['OrderReceiveHeader']['customer_id'])) ? $_POST['OrderReceiveHeader']['customer_id'] : '';
            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_address' => CHtml::value($customer, 'address'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $orderReceive = $this->instantiate($id);
            $this->loadState($orderReceive);
            $orderReceive->addDetail();

            $this->renderPartial('_detail', array(
                'orderReceive' => $orderReceive,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $orderReceive = $this->instantiate($id);
            $this->loadState($orderReceive);
            $orderReceive->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'orderReceive' => $orderReceive,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $orderReceive = $this->instantiate($id);
            $this->loadState($orderReceive);

            $totalQuantity = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $orderReceive->totalQuantity));
            $totalWeight = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderReceive->totalWeight));

            echo CJSON::encode(array(
                'totalQuantity' => $totalQuantity,
                'totalWeight' => $totalWeight,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $orderReceive = new OrderReceive(new OrderReceiveHeader(), array());
        else {
            $orderReceiveHeader = $this->loadModel($id);
            $orderReceive = new OrderReceive($orderReceiveHeader, $orderReceiveHeader->orderReceiveDetails);
        }

        return $orderReceive;
    }

    public function loadModel($id) {
        $model = OrderReceiveHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($orderReceive) {
        if (isset($_POST['OrderReceiveHeader'])) {
            $orderReceive->header->attributes = $_POST['OrderReceiveHeader'];
        }
        if (isset($_POST['OrderReceiveDetail'])) {
            foreach ($_POST['OrderReceiveDetail'] as $i => $item) {
                if (isset($orderReceive->details[$i]))
                    $orderReceive->details[$i]->attributes = $item;
                else {
                    $detail = new OrderReceiveDetail();
                    $detail->attributes = $item;
                    $orderReceive->details[] = $detail;
                }
            }
            if (count($_POST['OrderReceiveDetail']) < count($orderReceive->details))
                array_splice($orderReceive->details, $i + 1);
        }
        else
            $orderReceive->details = array();
    }
}
