<?php

class CertificateController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('certificateCreate') || Yii::app()->user->checkAccess('certificateView')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionWorkOrderList() {
        $workOrderHeader = Search::bind(new WorkOrderHeader('search'), isset($_GET['WorkOrderHeader']) ? $_GET['WorkOrderHeader'] : '');
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';

        $workOrderHeaderDataProvider = $workOrderHeader->searchByCertificate();
        $workOrderHeaderDataProvider->criteria->with = array(
            'saleOrder:resetScope' => array(
                'with' => array(
                    'customer:resetScope'
                )
            )
        );

        $workOrderHeaderDataProvider->criteria->compare("customer.company", $customerCompany, true);
        $workOrderHeaderDataProvider->criteria->compare("saleOrder.cn_ordinal", $cnOrdinal);
        $workOrderHeaderDataProvider->criteria->compare("saleOrder.cn_month", $cnMonth);
        $workOrderHeaderDataProvider->criteria->compare("saleOrder.cn_year", $cnYear);

        $workOrderHeaderDataProvider->criteria->compare('t.is_inactive', 0);
        $workOrderHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('workOrderList', array(
            'workOrderHeader' => $workOrderHeader,
            'workOrderHeaderDataProvider' => $workOrderHeaderDataProvider,
            'customerCompany' => $customerCompany,
            'cnOrdinal' => $cnOrdinal,
            'cnMonth' => $cnMonth,
            'cnYear' => $cnYear,
        ));
    }

    public function actionCreate($workOrderId) {
        $workOrder = WorkOrderHeader::model()->findByPk($workOrderId);
        $certificate = $this->instantiate(null);
        
        $certificate->header->work_order_header_id = $workOrderId;
        $certificate->header->cn_ordinal = $workOrder->cn_ordinal;
        $certificate->header->admin_id = Yii::app()->user->id;

//        $certificate->setProcessHeating();
//        $certificate->setProcessTempering1();
//        $certificate->setProcessTempering2();
        
        if (isset($_POST['Submit'])) {
            $this->loadState($certificate);

            $certificate->header->cn_month = date('n', strtotime($certificate->header->date));
            $certificate->header->cn_year = date('y', strtotime($certificate->header->date));

            if ($certificate->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $certificate->header->id));
            }
        }

        $this->render('create', array(
            'certificate' => $certificate,
        ));
    }

    public function actionUpdate($id) {
        $certificate = $this->instantiate($id);

        if (isset($_POST['Submit'])) {
            $this->loadState($certificate);
            if ($certificate->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $certificate->header->id));
            }
        }

        $this->render('update', array(
            'certificate' => $certificate,
        ));
    }

    public function actionView($id) {
        $certificate = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('certificate_header_id', $certificate->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('CertificateInspection', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($certificate->certificateInspections),
            ),
        ));

        $this->render('view', array(
            'certificate' => $certificate,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $certificate = $this->loadModel($id);

        $certificateInspections = CertificateInspection::model()->findAllByAttributes(array('certificate_header_id' => $certificate->id));

        $this->render('memo', array(
            'certificate' => $certificate,
            'certificateInspections' => $certificateInspections,
        ));
    }

    public function actionMemoNitriding($id) {
        $this->layout = '//layouts/memo';
        $certificate = $this->loadModel($id);

        $certificateInspections = CertificateInspection::model()->findAllByAttributes(array('certificate_header_id' => $certificate->id));

        $this->render('memoNitriding', array(
            'certificate' => $certificate,
            'certificateInspections' => $certificateInspections,
        ));
    }

    public function actionAdmin() {
        $certificate = Search::bind(new CertificateHeader('search'), isset($_GET['CertificateHeader']) ? $_GET['CertificateHeader'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $cnOrdinal = isset($_GET['CnOrdinal']) ? $_GET['CnOrdinal'] : '';
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $cnYear = isset($_GET['CnYear']) ? $_GET['CnYear'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $certificate->resetScope()->search();

        $dataProvider->criteria->with = array(
            'workOrderHeader:resetScope' => array(
                'with' => array(
                    'saleOrder:resetScope' => array(
                        'with' => array(
                            'customer:resetScope'
                        )
                    )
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
            'certificate' => $certificate,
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

            foreach ($model->details as $detail)
                $detail->delete();
            
            $model->header->delete();
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $certificate = $this->instantiate($id);
            $this->loadState($certificate);

            $certificate->details[] = new CertificateInspection();

            $this->renderPartial('_inspection', array(
                'certificate' => $certificate
            ));
        }
    }

    public function actionAjaxJsonLotNumber($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $certificate = $this->instantiate($id);

            $this->loadState($certificate);
			
            $lotNumberId = (isset($_POST['CertificateHeader']['nitriding_lot_id'])) ? $_POST['CertificateHeader']['nitriding_lot_id'] : '';
            $lotNumber = NitridingLot::model()->findByPk($lotNumberId);

            $object = array(
                'surface_hardness_standard' => CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.surface_hardness_standard')),
                'diffusion_standard' => CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.diffusion_standard')) . ' mm',
                'compound_layer_standard' => CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.compound_layer_standard')) . ' micron',
                'case_depth_standard' => CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.case_depth_standard')) . ' mm',              
                'surface_hardness_result' => CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.surface_hardness_result')),
                'diffusion_result' => CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.diffusion_result')) . ' mm',
                'compound_layer_result' => CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.compound_layer_result')) . ' micron',
                'case_depth_result' => CHtml::encode(CHtml::value($certificate->header, 'nitridingLot.case_depth_result')) . ' mm',
            );
			
            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $certificate = new Certificate(new CertificateHeader(), array());
        else {
            $certificateHeader = $this->loadModel($id);
            $certificate = new Certificate($certificateHeader, $certificateHeader->certificateInspections);
        }

        return $certificate;
    }

    public function loadModel($id) {
        $model = CertificateHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($certificate) {
        if (isset($_POST['CertificateHeader'])) {
            $certificate->header->attributes = $_POST['CertificateHeader'];
        }

        if (isset($_POST['CertificateInspection'])) {
            foreach ($_POST['CertificateInspection'] as $i => $item) {
                if (isset($certificate->details[$i]))
                    $certificate->details[$i]->attributes = $item;
                else {
                    $detail = new CertificateInspection();
                    $detail->attributes = $item;
                    $certificate->details[] = $detail;
                }
            }
            if (count($_POST['CertificateInspection']) < count($certificate->details))
                array_splice($certificate->details, $i + 1);
        }
        else
            $certificate->details = array();
    }

}
