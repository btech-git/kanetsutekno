<?php

class CustomerController extends CrudController
{
	public $layout = '//layouts/column2';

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
            if (!(Yii::app()->user->checkAccess('master') ))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('administrator')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

	public function actionCreate()
	{
		$customerPricingTypeTransaction = $this->instantiate(null);
		
        $pricingType = Search::bind(new PricingType('search'), isset($_GET['PricingType']) ? $_GET['PricingType'] : array());
		$pricingTypeDataProvider = $pricingType->search();
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($customerPricingTypeTransaction);
            
			if ($customerPricingTypeTransaction->save(Yii::app()->db))
				$this->redirect(array('view', 'id'=>$customerPricingTypeTransaction->customer->id));
		}

		$this->render('create', array(
			'customerPricingTypeTransaction'=>$customerPricingTypeTransaction,
			'pricingType' => $pricingType,
			'pricingTypeDataProvider' => $pricingTypeDataProvider
		));
	}

	public function actionUpdate($id)
	{
		$customerPricingTypeTransaction = $this->instantiate($id);
		
        $pricingType = Search::bind(new PricingType('search'), isset($_GET['PricingType']) ? $_GET['PricingType'] : array());
		$pricingTypeDataProvider = $pricingType->search();
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($customerPricingTypeTransaction);
            
			if ($customerPricingTypeTransaction->save(Yii::app()->db))
				$this->redirect(array('view', 'id'=>$customerPricingTypeTransaction->customer->id));
		}

		$this->render('update', array(
			'customerPricingTypeTransaction'=>$customerPricingTypeTransaction,
			'pricingType' => $pricingType,
			'pricingTypeDataProvider' => $pricingTypeDataProvider
		));
	}

	public function actionView($id)
	{
        $model = $this->loadModel($id);
        
        $criteria = new CDbCriteria;
        $criteria->compare('customer_id', $model->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('CustomerPricingType', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($model->customerPricingTypes),
            ),
        ));

		$this->render('view', array(
			'model' => $model,
			'detailsDataProvider' => $detailsDataProvider,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$this->loadModel($id)->delete();

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionAdmin()
	{
		$model = new Customer('search');
		$model->unsetAttributes();
		if (isset($_GET['Customer']))
			$model->attributes = $_GET['Customer'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function actionAjaxHtmlAddPricingType($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$customerPricingTypeTransaction = $this->instantiate($id);

			$this->loadState($customerPricingTypeTransaction);

			if ($_POST['PricingTypeId'] != null)
				$customerPricingTypeTransaction->addPricingType($_POST['PricingTypeId']);

			$this->renderPartial('_material', array(
				'customerPricingTypeTransaction' => $customerPricingTypeTransaction,
			));
		}
	}
	
	public function actionAjaxHtmlRemoveMaterial($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$customerPricingTypeTransaction = $this->instantiate($id);

			$this->loadState($customerPricingTypeTransaction);

			$customerPricingTypeTransaction->removeDetailAt($index);

			$this->renderPartial('_material', array(
				'customerPricingTypeTransaction' => $customerPricingTypeTransaction,
			));
		}
	}
	public function instantiate($id)
	{
		if (empty($id))
			$customerPricingTypeTransaction = new CustomerMaterialProcessTransaction(new Customer(), array());
		else
		{
			$customer = $this->loadModel($id);
			$customerPricingTypeTransaction = new CustomerMaterialProcessTransaction($customer, $customer->customerPricingTypes);
		}
		return $customerPricingTypeTransaction;
	}
	
	public function loadModel($id)
	{
		$model = Customer::model()->findByPk($id);
        
		if ($model === null)
			throw new CHttpException(404, 'No Record Found.');
        
		return $model;
	}
	
	public function loadState(&$customerPricingTypeTransaction)
	{
		if (isset($_POST['Customer']))
			$customerPricingTypeTransaction->customer->attributes = $_POST['Customer'];
		
		if (isset($_POST['CustomerPricingType']))
		{
			foreach ($_POST['CustomerPricingType'] as $i => $item)
			{
				if (isset($customerPricingTypeTransaction->customerPricingTypes[$i]))
					$customerPricingTypeTransaction->customerPricingTypes[$i]->attributes = $item;
				else
				{
					$customerPricingType = new CustomerPricingType();
					$customerPricingType->attributes = $item;
					$customerPricingTypeTransaction->customerPricingTypes[] = $customerPricingType;
				}
			}
			if (count($_POST['CustomerPricingType']) < count($customerPricingTypeTransaction->customerPricingTypes))
				array_splice($customerPricingTypeTransaction->customerPricingTypes, $i + 1);
		}
		else
			$customerPricingTypeTransaction->customerPricingTypes = array();
	}
	
}
