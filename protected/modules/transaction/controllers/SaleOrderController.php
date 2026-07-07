<?php

class SaleOrderController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('saleOrderCreate') || Yii::app()->user->checkAccess('saleOrderEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }
    
    public function actionUpload($saleOrder) {
        $targetDir = dirname(Yii::app()->request->scriptFile) . '/images/saleOrder/';
        $fileName = $_FILES['file']['name'];
        $targetFile = $targetDir . $fileName;
        
        if( move_uploaded_file($_FILES['file']['tmp_name'], $targetFile))
            $saleOrder->header->filename->save(true, array('filename'));
          
    }

    public function saveImageFile($model) {
        
//        $target_path = "upload/";
//        $target_path = $target_path . basename( $_FILES['uploadedfile']['name']); 
        $target_path = dirname(Yii::app()->request->scriptFile) . '/images/saleOrder/' . $_FILES['uploadedfile']['name'];

        if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $target_path)) {
            echo "The file ".  basename( $_FILES['uploadedfile']['name']). 
            " has been uploaded";
        } else{
            echo "There was an error uploading the file, please try again!";
        }

//        if ($model->header->file) {
//            $originalPath = dirname(Yii::app()->request->scriptFile) . '/images/saleOrder/' . $model->header->filename;
//            $model->header->file->saveAs($originalPath);
//
//            require_once( dirname(Yii::app()->request->scriptFile) . '/protected/extensions/phpthumb/ThumbLib.inc.php' );
//
//            $image = PhpThumbFactory::create($originalPath);
//            $image->resize(300, 300)->save($originalPath);
//        }
    }

    public function actionOrderReceiveList() {
        $orderReceive = Search::bind(new OrderReceiveHeader('search'), isset($_GET['OrderReceiveHeader']) ? $_GET['OrderReceiveHeader'] : '');
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $orderReceiveDataProvider = $orderReceive->searchBySaleOrder();

        $orderReceiveDataProvider->criteria->with = array(
            'customer:resetScope',
        );

        $orderReceiveDataProvider->criteria->addCondition("customer.company LIKE :company");
        $orderReceiveDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $orderReceiveDataProvider->criteria->order = 't.date DESC';

        $this->render('orderReceiveList', array(
            'orderReceive' => $orderReceive,
            'orderReceiveDataProvider' => $orderReceiveDataProvider,
            'customerCompany' => $customerCompany
        ));
    }

    public function actionCreate($orderReceiveId) {
        $saleOrder = $this->instantiate(null);
        $orderReceive = OrderReceiveHeader::model()->findByPk($orderReceiveId);
        
        $saleOrder->header->order_receive_header_id = $orderReceiveId;
		$saleOrder->header->cn_ordinal = $orderReceive->cn_ordinal;
        $saleOrder->header->date = date('Y-m-d');
		$saleOrder->header->admin_id = Yii::app()->user->id;
		$saleOrder->header->customer_id = $orderReceive->customer_id;
		$saleOrder->header->delivery_number_reference = $orderReceive->customer_delivery_number;
        $saleOrder->addDetailByOrderReceive($orderReceiveId);

        $materialEquivalent = Search::bind(new MaterialEquivalent('search'), isset($_GET['MaterialEquivalent']) ? $_GET['MaterialEquivalent'] : array());
        $materialEquivalentDataProvider = $materialEquivalent->search();
        $materialEquivalentDataProvider->criteria->with = array(
            'material:resetScope',
        );

        $processTypeId = isset($_GET['SaleOrder']['process_type_id']) ? $_GET['SaleOrder']['process_type_id'] : '';

        if ((int)$processTypeId == 1 || (int)$processTypeId == 2 || (int)$processTypeId == 3 || (int)$processTypeId == 5 || (int)$processTypeId == 6) {
            $materialEquivalentDataProvider->criteria->addCondition("material.type = 1");
        } elseif ((int)$processTypeId == 7) {
            $materialEquivalentDataProvider->criteria->addCondition("material.type = 3");
        } elseif ((int)$processTypeId == 8) {
            $materialEquivalentDataProvider->criteria->addCondition("material.type = 4");            
        } elseif ((int)$processTypeId == 9) {
            $materialEquivalentDataProvider->criteria->addCondition("material.type = 6");            
        } elseif ((int)$processTypeId == 10) {
            $materialEquivalentDataProvider->criteria->addCondition("material.type = 5");            
        } elseif ((int)$processTypeId == 4) {
            $materialEquivalentDataProvider->criteria->addCondition("material.type = 2");            
        }

        if (isset($_POST['Submit'])) {
            $this->loadState($saleOrder);
//            $saleOrder->orderReceiveDetailIsProcessedList = $_POST['OrderReceiveDetailIsProcessedList'];
			
            $saleOrder->header->cn_month = date('n', strtotime($saleOrder->header->date));
            $saleOrder->header->cn_year = date('y', strtotime($saleOrder->header->date));
			
            if ($saleOrder->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $saleOrder->header->id));
        }

        $this->render('create', array(
            'saleOrder' => $saleOrder,
            'materialEquivalent' => $materialEquivalent,
            'materialEquivalentDataProvider' => $materialEquivalentDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $saleOrder = $this->instantiate($id);
        
        $materialEquivalent = Search::bind(new MaterialEquivalent('search'), isset($_GET['MaterialEquivalent']) ? $_GET['MaterialEquivalent'] : array());
        $materialEquivalentDataProvider = $materialEquivalent->search();

        if (isset($_POST['Submit'])) {

            $this->loadState($saleOrder);

            if ($saleOrder->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleOrder->header->id));
        }

        $this->render('update', array(
            'saleOrder' => $saleOrder,
            'materialEquivalent' => $materialEquivalent,
            'materialEquivalentDataProvider' => $materialEquivalentDataProvider,
        ));
    }

    public function actionImage($id) {
        
        $saleOrder = $this->instantiate($id);

        if (!empty($_FILES)) {
            $targetDir = dirname(Yii::app()->request->scriptFile) . '/images/saleOrder/';
            $fileName = CUploadedFile::getInstanceByName('uploadimg');
 
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['uploadimg']['tmp_name'], $targetFile)) {
                $saleOrder->header->filename = $fileName;
                if ($saleOrder->header->save(true, array('filename'))) {
                    $this->redirect(array('view', 'id' => $saleOrder->header->id));
                }
            }
        }

        $this->render('changeImage', array(
            'saleOrder' => $saleOrder,
        ));
    }

    public function actionView($id) {
        $saleOrder = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('sale_order_id', $saleOrder->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('SaleOrderReceive', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($saleOrder->saleOrderReceives),
            ),
        ));

        $this->render('view', array(
            'saleOrder' => $saleOrder,
			'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $saleOrder = $this->loadModel($id);

        $this->render('memo', array(
            'saleOrder' => $saleOrder,
        ));
    }

    public function actionAdmin() {
        $saleOrder = Search::bind(new SaleOrder('search'), isset($_GET['SaleOrder']) ? $_GET['SaleOrder'] : array());
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleOrder->resetScope()->search();
        $dataProvider->criteria->with = array('customer:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $customerCompany = (isset($_GET['SaleOrder']['customerCompany'])) ? $_GET['SaleOrder']['customerCompany'] : '';
        
        if (!empty($customerCompany)) {
            $dataProvider->criteria->with = array('customer:resetScope');
            $dataProvider->criteria->compare('customer.id', $customerCompany);
        }

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);
		$dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'saleOrder' => $saleOrder,
            'dataProvider' => $dataProvider,
            'date' => $date,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->header->workOrderHeaders != NULL) {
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
            $customerId = (isset($_POST['SaleOrder']['customer_id'])) ? $_POST['SaleOrder']['customer_id'] : '';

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

    public function actionAjaxJsonProcessType($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);

            $this->loadState($saleOrder);
			
            $processTypeId = (isset($_POST['SaleOrder']['process_type_id'])) ? $_POST['SaleOrder']['process_type_id'] : '';
            $processType = ProcessType::model()->findByPk($processTypeId);

            $materialEquivalentId = (isset($_POST['SaleOrder']['material_equivalent_id'])) ? $_POST['SaleOrder']['material_equivalent_id'] : '';
            $materialEquivalent = MaterialEquivalent::model()->findByPk($materialEquivalentId);

            if ((int)$processType->is_using_depth === 1) {
                $depth = CHtml::activeDropDownList($saleOrder->header, 'nitriding_depth_id', CHtml::listData(NitridingDepth::model()->findAll(), 'id', 'value'), array('empty' => '-Select Depth-'));
                $materialThickness = '';
            } elseif ((int)$processType->is_using_depth === 0) {
                $depth = '';
                $materialThickness = ($materialEquivalent == null) ? '' : CHtml::activeDropDownList($saleOrder->header, 'material_thickness_id', CHtml::listData(MaterialThickness::model()->findAllByAttributes(array('material_id' => $materialEquivalent->material_id)), 'id', 'thickness'), array('empty' => '-- Pilih Ketebalan --'));
            } else {
                $depth = '';
                $materialThickness = '';
            }

            if ((int)$processType->is_using_depth === 1){
                $object = array(
                    'depth' => $depth,
                    'material_thickness' => $materialThickness,
                    'tblChecklist' => "
                    <tr>
                        <td colspan='2' style='font-weight: bold'>Check list sebelum nitriding</td>
                    </tr>
                    <tr>
                        <td width='40%''>Material diragukan</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'material_doubtful', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Design kritis</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'design', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Sudah pernah di Nitriding</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'nitriding_processed', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Resiko deformasi</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'risk', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>",
                );
            } elseif ((int)$processType->is_using_depth === 0) {
                $object = array(
                    'depth' => $depth,
                    'material_thickness' => $materialThickness,
                    'tblChecklist' => "
                    <tr>
                        <td colspan='2' style='font-weight: bold'>Check list sebelum harden</td>
                    </tr>
                    <tr>
                        <td width='40%''>Jenis material diragukan</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'material_doubtful', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Design kritis</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'design', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Wire Cut</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'wire_cut', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Design tidak simetris</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'asymmetrical_design', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Resiko deformasi</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'risk', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Sudah pernah dikeraskan</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'is_hardness', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>
                    <tr>
                        <td>Sudah flame harden</td>
                        <td>".
                            CHtml::activeRadioButtonList($saleOrder->header, 'is_flame_harden', array(
                                1 => 'Ya',
                                0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                            ))."
                        </td>
                    </tr>",
                );
            } elseif ((int)$processType->is_using_depth === 2){
                $object = array(
                    'depth' => $depth,
                    'material_thickness' => $materialThickness,
                    'tblChecklist' => "",
                );
            }
            
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonMaterial($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);

            $this->loadState($saleOrder);

            $processTypeId = (isset($_POST['SaleOrder']['process_type_id'])) ? $_POST['SaleOrder']['process_type_id'] : '';
            $processType = ProcessType::model()->findByPk($processTypeId);

            $materialEquivalentId = (isset($_POST['SaleOrder']['material_equivalent_id'])) ? $_POST['SaleOrder']['material_equivalent_id'] : '';
            $materialEquivalent = MaterialEquivalent::model()->findByPk($materialEquivalentId);
            
            $object = array(
                'material_name' => CHtml::value($materialEquivalent, 'name'),
                'material_thickness' => ($processType->is_using_depth == 1) ? '' : CHtml::activeDropDownList($saleOrder->header, 'material_thickness_id', CHtml::listData(MaterialThickness::model()->findAllByAttributes(array('material_id' => $materialEquivalent->material_id)), 'id', 'thickness'), array('empty' => '-- Pilih Ketebalan --'))
            );
                
            echo CJSON::encode($object);
        }
    }

	public function actionAjaxAddDetail($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$saleOrder = $this->instantiate($id);
			$this->loadState($saleOrder);
			
			$saleOrder->details[] = new SaleOrderDimension();
			
			$this->renderPartial('_dimension', array(
				'saleOrder' => $saleOrder
			));
		}
	}

	public function actionAjaxHtmlRemoveDetail($index, $id) {
		if (Yii::app()->request->isAjaxRequest) {
			$saleOrder = $this->instantiate($id);

			$this->loadState($saleOrder);

			$saleOrder->removeDetail($index);

			$this->renderPartial('_detailReceive', array(
				'saleOrder' => $saleOrder,
			));
		}
	}

    public function instantiate($id) {
        if (empty($id))
            $saleOrder = new SaleOrderComponent(new SaleOrder(), array(), array());
        else {
            $saleOrderOnly = $this->loadModel($id);
            $saleOrder = new SaleOrderComponent($saleOrderOnly, $saleOrderOnly->saleOrderReceives, array());
        }

        return $saleOrder;
    }

    public function loadModel($id) {
        $model = SaleOrder::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($saleOrder) {
        if (isset($_POST['SaleOrder'])) {
            $saleOrder->header->attributes = $_POST['SaleOrder'];
        }
		
		if (isset($_POST['SaleOrderReceive']))
		{
			foreach ($_POST['SaleOrderReceive'] as $i => $item)
			{
				if (isset($saleOrder->details[$i]))
					$saleOrder->details[$i]->attributes = $item;
				else
				{
					$detail = new SaleOrderReceive();
					$detail->attributes = $item;
					$saleOrder->details[] = $detail;
				}
			}
			if (count($_POST['SaleOrderReceive']) < count($saleOrder->details))
				array_splice($saleOrder->details, $i + 1);
		}
		else
			$saleOrder->details = array();
    }
}
