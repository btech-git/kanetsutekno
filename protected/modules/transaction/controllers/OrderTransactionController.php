<?php

class OrderTransactionController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('orderTransactionCreate') || Yii::app()->user->checkAccess('orderTransactionEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionOrderReceiveHeaderList() {
        $orderReceiveHeader = Search::bind(new OrderReceiveHeader('search'), isset($_GET['OrderReceiveHeader']) ? $_GET['OrderReceiveHeader'] : '');
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $orderReceiveHeaderDataProvider = $orderReceiveHeader->searchByOrderTransaction();
        $orderReceiveHeaderDataProvider->criteria->with = array(
            'customer:resetScope'
        );

        $orderReceiveHeaderDataProvider->criteria->addCondition("customer.company LIKE :company");
        $orderReceiveHeaderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";
        $orderReceiveHeaderDataProvider->criteria->order = 't.date DESC';

        $this->render('orderReceiveHeaderList', array(
            'orderReceiveHeader' => $orderReceiveHeader,
            'orderReceiveHeaderDataProvider' => $orderReceiveHeaderDataProvider,
            'customerCompany' => $customerCompany
        ));
    }

    public function actionCreate($orderReceiveHeaderId) {
        $orderTransaction = $this->instantiate(null);
        $orderReceiveHeader = OrderReceiveHeader::model()->findByPk($orderReceiveHeaderId);
        
        $orderTransaction->header->admin_id = Yii::app()->user->id;
        $orderTransaction->header->admin_id_approval = NULL;
        $orderTransaction->header->date = date('Y-m-d');
        $orderTransaction->header->date_approval = NULL;
        $orderTransaction->header->order_receive_header_id = $orderReceiveHeaderId;
        $orderTransaction->header->is_tax = 1;
        $orderTransaction->header->customer_id_billing = $orderReceiveHeader->customer_id;
        $orderTransaction->header->customer_id_shipping = $orderReceiveHeader->customer_id;
        $orderTransaction->header->employee_id_salesman = $orderReceiveHeader->customer->employee_id_salesman;
        $orderTransaction->addDetailByOrderReceive($orderReceiveHeaderId);

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();

        if (isset($_POST['Submit'])) {
            $this->loadState($orderTransaction);
//            $orderTransaction->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($orderTransaction->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($orderTransaction->header->date)));
            $orderTransaction->header->cn_month = date('n', strtotime($orderTransaction->header->date));
            $orderTransaction->header->cn_year = date('y', strtotime($orderTransaction->header->date));

            if ($orderTransaction->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $orderTransaction->header->id));
        }

        $this->render('create', array(
            'orderTransaction' => $orderTransaction,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $orderTransaction = $this->instantiate($id);

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();

        $details = array();
        foreach ($orderTransaction->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $orderTransaction->details = $details;

        if (isset($_POST['Submit'])) {

            $this->loadState($orderTransaction);

            if ($orderTransaction->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $orderTransaction->header->id));
        }

        $this->render('update', array(
            'orderTransaction' => $orderTransaction,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionView($id) {
        $orderTransaction = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('order_Transaction_header_id', $orderTransaction->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('OrderTransactionDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($orderTransaction->orderTransactionDetails),
            ),
        ));
        
        if (isset($_POST['Submit']) && (int)$orderTransaction->is_approved !== 1) {
            $orderTransaction->is_approved = 1;
            $orderTransaction->date_approval = date('Y-m-d');
            $orderTransaction->admin_id_approval = Yii::app()->user->id;

            if ($orderTransaction->save())
                Yii::app()->user->setFlash('confirm', 'Your Quotation has been confirmed!!!');
            else
                Yii::app()->user->setFlash('confirm', 'Your Quotation failed to confirmed!!!');

            $this->refresh();
        }

        $this->render('view', array(
            'orderTransaction' => $orderTransaction,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $orderTransaction = $this->loadModel($id);

        $this->render('memo', array(
            'orderTransaction' => $orderTransaction,
        ));
    }

    public function actionMemoInvoice($id) {
        $this->layout = '//layouts/memo';
        $orderTransaction = $this->loadModel($id);

        $orderTransaction->is_printed = 1;
        $orderTransaction->save();

        $this->render('memoInvoice', array(
            'orderTransaction' => $orderTransaction,
        ));
    }

    public function actionAdmin() {
        $orderTransaction = Search::bind(new OrderTransactionHeader('search'), isset($_GET['OrderTransactionHeader']) ? $_GET['OrderTransactionHeader'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $orderTransaction->search();
        $dataProvider->criteria->with = array('customerIdBilling:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        if (!empty($customerCompany)) 
            $dataProvider->criteria->compare("customerIdBilling.company", $customerCompany, true);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'orderTransaction' => $orderTransaction,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    public function actionAdminInvoice() {
        $orderTransaction = Search::bind(new OrderTransactionHeader('search'), isset($_GET['OrderTransactionHeader']) ? $_GET['OrderTransactionHeader'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $orderTransaction->search();
        $dataProvider->criteria->with = array('customerIdBilling:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        if (!empty($customerCompany)) 
            $dataProvider->criteria->compare("customerIdBilling.company", $customerCompany, true);

        $dataProvider->criteria->compare('t.is_approved', 1);
        $dataProvider->criteria->compare('t.is_printed', 0);
        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('adminInvoice', array(
            'orderTransaction' => $orderTransaction,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    public function actionAdminTax() {
        $orderTransaction = Search::bind(new OrderTransactionHeader('search'), isset($_GET['OrderTransactionHeader']) ? $_GET['OrderTransactionHeader'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $orderTransaction->search();
        $dataProvider->criteria->with = array('customerIdBilling:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        if (!empty($customerCompany)) 
            $dataProvider->criteria->compare("customerIdBilling.company", $customerCompany, true);

        $dataProvider->criteria->compare('t.is_approved', 1);
        $dataProvider->criteria->compare('t.is_inactive', 0);

        $arr_category = array();
        if (isset($_GET['SaveExcel'])) {
            if (isset($_GET['selectedIds'])) {
                foreach ($_GET['selectedIds'] as $id) {
                    $orderTransaction = $this->loadModel($id);
                    array_push($arr_category, $orderTransaction->attributes);
                }
            }
        }

        if ($arr_category) {
            if (isset($_GET['SaveExcel']))
                $this->saveToExcel($arr_category, array('startDate' => $startDate, 'endDate' => $endDate));
        }

        $this->render('adminTax', array(
            'orderTransaction' => $orderTransaction,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->header->OrderTransactionReturnHeaders != NULL) {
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

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['OrderTransactionHeader']['customer_id_shipping'])) ? $_POST['OrderTransactionHeader']['customer_id_shipping'] : '';
            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_salesman' => CHtml::value($customer, 'employeeIdSalesman.name'),
                'customer_payment_term' => CHtml::value($customer, 'paymentTerm.name'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlUpdateDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $orderTransaction = $this->instantiate($id);
            $this->loadState($orderTransaction);
            $customerId = (isset($_POST['OrderTransactionHeader']['customer_id_billing'])) ? $_POST['OrderTransactionHeader']['customer_id_billing'] : '';
            $orderTransaction->header->customer_id_billing = $customerId;

            $this->renderPartial('_detail', array(
                'orderTransaction' => $orderTransaction,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $orderTransaction = $this->instantiate($id);
            $this->loadState($orderTransaction);
            $orderTransaction->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'orderTransaction' => $orderTransaction,
            ));
        }
    }

    public function actionAjaxJsonSaleProcessType($id, $index, $mode) {
        if (Yii::app()->request->isAjaxRequest) {
            
            $orderTransaction = $this->instantiate($id);
            $this->loadState($orderTransaction);
            
            if ((int)$mode === 1) {
                $orderTransaction->details[$index]->unit_price = $orderTransaction->details[$index]->unitPrice;
                $orderTransaction->details[$index]->discount = $orderTransaction->details[$index]->discountMaster;
            }
            
            $unitPrice = CHtml::encode(CHtml::value($orderTransaction->details[$index], 'unit_price'));
            $discount = CHtml::encode(CHtml::value($orderTransaction->details[$index], 'discount'));
            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($orderTransaction->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->subTotal));
            $totalQuantity = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $orderTransaction->totalQuantity));
            $totalWeight = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->totalWeight));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->grandTotal));
            
            echo CJSON::encode(array(
                'unit_price' => $unitPrice,
                'discount' => $discount,
                'total' => $total,
                'subTotal' => $subTotal,
                'totalQuantity' => $totalQuantity,
                'totalWeight' => $totalWeight,
                'taxValue' => $taxValue,
                'grandTotal' => $grandTotal,
            ));
        }
    }
    
    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            
            $orderTransaction = $this->instantiate($id);
            $this->loadState($orderTransaction);
            
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->subTotal));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->grandTotal));

            echo CJSON::encode(array(
                'subTotal' => $subTotal,
                'taxValue' => $taxValue,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    protected function saveToExcel($arr_category, array $options = array()) {

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Kanetsu Tekno Indonesia');
        $documentProperties->setTitle('Faktur Pajak Penjualan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Faktur Pajak Penjualan');

        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);
        $worksheet->getColumnDimension('F')->setAutoSize(true);
        $worksheet->getColumnDimension('G')->setAutoSize(true);
        $worksheet->getColumnDimension('H')->setAutoSize(true);
        $worksheet->getColumnDimension('I')->setAutoSize(true);
        $worksheet->getColumnDimension('J')->setAutoSize(true);
        $worksheet->getColumnDimension('K')->setAutoSize(true);
        $worksheet->getColumnDimension('L')->setAutoSize(true);
        $worksheet->getColumnDimension('M')->setAutoSize(true);
        $worksheet->getColumnDimension('N')->setAutoSize(true);
        $worksheet->getColumnDimension('P')->setAutoSize(true);
        $worksheet->getColumnDimension('Q')->setAutoSize(true);
        $worksheet->getColumnDimension('R')->setAutoSize(true);
        $worksheet->getColumnDimension('S')->setAutoSize(true);


        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:S3')->getFont()->setBold(true);

        $worksheet->setCellValue('A1', 'FK');
        $worksheet->setCellValue('B1', 'KD_JENIS_TRANSAKSI');
        $worksheet->setCellValue('C1', 'FG_PENGGANTI');
        $worksheet->setCellValue('D1', 'NOMOR_FAKTUR');
        $worksheet->setCellValue('E1', 'MASA_PAJAK');
        $worksheet->setCellValue('F1', 'TAHUN PAJAK');
        $worksheet->setCellValue('G1', 'TANGGAL_FAKTUR');
        $worksheet->setCellValue('H1', 'NPWP');
        $worksheet->setCellValue('I1', 'NAMA');
        $worksheet->setCellValue('J1', 'ALAMAT_LENGKAP');
        $worksheet->setCellValue('K1', 'JUMLAH_DPP');
        $worksheet->setCellValue('L1', 'JUMLAH_PPN');
        $worksheet->setCellValue('M1', 'JUMLAH PPNBM');
        $worksheet->setCellValue('N1', 'ID_KETERANGAN_TAMBAHAN');
        $worksheet->setCellValue('O1', 'FG_UANG_MUKA');
        $worksheet->setCellValue('P1', 'UANG_MUKA_DPP');
        $worksheet->setCellValue('Q1', 'UANG_MUKA_PPN');
        $worksheet->setCellValue('R1', 'UANG_MUKA_PPNBM');
        $worksheet->setCellValue('S1', 'REFERENSI');

        $worksheet->setCellValue('A2', 'LT');
        $worksheet->setCellValue('B2', 'NPWP');
        $worksheet->setCellValue('C2', 'NAMA');
        $worksheet->setCellValue('D2', 'JALAN');
        $worksheet->setCellValue('E2', 'BLOK');
        $worksheet->setCellValue('F2', 'NOMOR');
        $worksheet->setCellValue('G2', 'RT');
        $worksheet->setCellValue('H2', 'RW');
        $worksheet->setCellValue('I2', 'KECAMATAN');
        $worksheet->setCellValue('J2', 'KELURAHAN');
        $worksheet->setCellValue('K2', 'KABUPATEN');
        $worksheet->setCellValue('L2', 'PROPINSI');
        $worksheet->setCellValue('M2', 'KODE_POS');
        $worksheet->setCellValue('N2', 'NOMOR_TELEPON');

        $worksheet->setCellValue('A3', 'OF');
        $worksheet->setCellValue('B3', 'KODE_OBJEK');
        $worksheet->setCellValue('C3', 'NAMA');
        $worksheet->setCellValue('D3', 'HARGA_SATUAN');
        $worksheet->setCellValue('E3', 'JUMLAH_BARANG');
        $worksheet->setCellValue('F3', 'HARGA_TOTAL');
        $worksheet->setCellValue('G3', 'DISKON');
        $worksheet->setCellValue('H3', 'DPP');
        $worksheet->setCellValue('I3', 'PPN');
        $worksheet->setCellValue('J3', 'TARIF_PPNBM');
        $worksheet->setCellValue('K3', 'PPNBM');

        $counter = 4;
        foreach ($arr_category as $i => $header) {
            $orderTransaction = OrderTransactionHeader::model()->findByPk($header['id']);

            $worksheet->setCellValue("A{$counter}", 'FK');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("B{$counter}", '01', PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("C{$counter}", '0');

            $invoiceNumber = $orderTransaction->tax_invoice_number;
            $invoiceNumber = str_replace('.', '', $invoiceNumber);
            $invoiceNumber = str_replace('-', '', $invoiceNumber);
            $invoiceNumber = substr($invoiceNumber, 3);

            $worksheet->setCellValueExplicit("D{$counter}", $invoiceNumber, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("E{$counter}", Yii::app()->dateFormatter->format("MM", strtotime($orderTransaction['date'])));
            $worksheet->setCellValue("F{$counter}", Yii::app()->dateFormatter->format("yyyy", strtotime($orderTransaction['date'])));
            $worksheet->setCellValue("G{$counter}", Yii::app()->dateFormatter->format("dd/MM/yyyy", strtotime($orderTransaction['date'])));

            $worksheet->getStyle("H{$counter}")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

            $npwp = str_replace('.', '', CHtml::value($orderTransaction, 'customerIdBilling.tax_registration_number'));
            $npwp = str_replace('-', '', $npwp);

            $worksheet->setCellValueExplicit("H{$counter}", $npwp, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("I{$counter}", strtoupper(CHtml::value($orderTransaction, 'customerIdBilling.company')));
            $worksheet->setCellValue("J{$counter}", strtoupper(CHtml::value($orderTransaction, 'customer.address')));
            $worksheet->setCellValue("K{$counter}", floor(CHtml::encode(CHtml::value($orderTransaction, 'subTotal'))));
            $worksheet->setCellValue("L{$counter}", round(CHtml::encode(CHtml::value($orderTransaction, 'calculatedTax'))));
            $worksheet->setCellValue("M{$counter}", '0');
            $worksheet->setCellValue("N{$counter}", '0');
            $worksheet->setCellValue("O{$counter}", '0');
            $worksheet->setCellValue("P{$counter}", '0');
            $worksheet->setCellValue("Q{$counter}", '0');
            $worksheet->setCellValue("R{$counter}", '0');
            $worksheet->setCellValue("S{$counter}", CHtml::encode($orderTransaction->getCodeNumber(OrderTransactionHeader::CN_CONSTANT_INVOICE)));

            $counter++;

            $nomor = 1;
            foreach ($orderTransaction->orderTransactionDetails as $i => $detail) {
                if ($detail->is_inactive == 0) {
                    $worksheet->setCellValue("A{$counter}", 'OF');
                    $worksheet->setCellValue("B{$counter}", CHtml::value($detail, 'orderReceiveDetail.item_name'));

                    $worksheet->getStyle("C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                    $worksheet->setCellValue("C{$counter}", CHtml::value($detail, "orderReceiveDetail.material_name"));
                    $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($detail, 'unit_price')));
                    $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($detail, 'quantity')));
                    $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($detail, 'total')));
                    $worksheet->getStyle("G{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                    $worksheet->setCellValue("G{$counter}", '0');
                    $worksheet->setCellValue("H{$counter}", floor(CHtml::encode(CHtml::value($detail, 'total'))));
                    $worksheet->setCellValue("I{$counter}", round(CHtml::encode(CHtml::value($detail, 'totalWithTax'))));
                    $worksheet->setCellValue("J{$counter}", CHtml::encode(0));
                    $worksheet->setCellValue("K{$counter}", CHtml::encode(0));

                    $counter++;
                }
            }

            $counter++;
        }


		header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Faktur Pajak.csv"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
    
    public function instantiate($id) {
        if (empty($id))
            $orderTransaction = new OrderTransaction(new OrderTransactionHeader(), array());
        else {
            $orderTransactionHeader = $this->loadModel($id);
            $orderTransaction = new OrderTransaction($orderTransactionHeader, $orderTransactionHeader->orderTransactionDetails);
        }

        return $orderTransaction;
    }

    public function loadModel($id) {
        $model = OrderTransactionHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($orderTransaction) {
        if (isset($_POST['OrderTransactionHeader'])) {
            $orderTransaction->header->attributes = $_POST['OrderTransactionHeader'];
        }
        if (isset($_POST['OrderTransactionDetail'])) {
            foreach ($_POST['OrderTransactionDetail'] as $i => $item) {
                if (isset($orderTransaction->details[$i]))
                    $orderTransaction->details[$i]->attributes = $item;
                else {
                    $detail = new OrderTransactionDetail();
                    $detail->attributes = $item;
                    $orderTransaction->details[] = $detail;
                }
            }
            if (count($_POST['OrderTransactionDetail']) < count($orderTransaction->details))
                array_splice($orderTransaction->details, $i + 1);
        }
        else
            $orderTransaction->details = array();
    }
}
