<?php /* @var $this Controller */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="language" content="en" />

        <!-- blueprint CSS framework -->
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print" />
        <!--[if lt IE 8]>
        <link rel="stylesheet" type="text/css" href="<?php //echo Yii::app()->request->baseUrl; ?>/css/ie.css" media="screen, projection" />
        <![endif]-->

        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css" />

        <title><?php echo CHtml::encode($this->pageTitle); ?></title>
    </head>

    <body>

        <div class="container" id="page">

            <div id="header">
                <div id="logo"><?php echo CHtml::encode(Yii::app()->name); ?></div>
            </div><!-- header -->

            <div id="mainmenu">
                <?php $this->widget('zii.widgets.CMenu', array(
                    'items' => array(
                        array('label' => 'Master', 'url' => array('/site/page', 'view' => 'master'), 'visible' => Yii::app()->user->checkAccess('master')),
                        array('label' => 'User Account', 'url' => array('/admin/admin/admin'), 'visible' => Yii::app()->user->checkAccess('administrator')),
                        array('label' => 'Transaction', 'url' => array('/site/page', 'view' => 'transaction'),
                            'visible' => Yii::app()->user->checkAccess('saleOrderCreate')
                            || Yii::app()->user->checkAccess('workOrderCreate')
                            || Yii::app()->user->checkAccess('certificateCreate')
                            || Yii::app()->user->checkAccess('transactionOrderCreate')
                            || Yii::app()->user->checkAccess('saleInvoiceCreate')
                            || Yii::app()->user->checkAccess('purchaseOrderCreate')
                            || Yii::app()->user->checkAccess('receiveCreate')
                            || Yii::app()->user->checkAccess('purchaseInvoiceCreate')
                            || Yii::app()->user->checkAccess('purchasePaymentCreate')
                            || Yii::app()->user->checkAccess('purchaseAccessoriesCreate')
                        ),
                        array('label' => 'Management', 'url' => array('/site/page', 'view' => 'management'),
                            'visible' => Yii::app()->user->checkAccess('saleOrderEdit')
                            || Yii::app()->user->checkAccess('workOrderEdit')
                            || Yii::app()->user->checkAccess('certificateEdit')
                            || Yii::app()->user->checkAccess('transactionOrderEdit')
                            || Yii::app()->user->checkAccess('saleInvoiceEdit')
                            || Yii::app()->user->checkAccess('purchaseOrderEdit')
                            || Yii::app()->user->checkAccess('receiveEdit')
                            || Yii::app()->user->checkAccess('purchaseInvoiceEdit')
                            || Yii::app()->user->checkAccess('purchasePaymentEdit')
                            || Yii::app()->user->checkAccess('purchaseAccessoriesEdit')
                        ),
                        array('label' => 'Report', 'url' => array('/site/page', 'view' => 'report'),
                            'visible' => Yii::app()->user->checkAccess('saleOrderReport')
                            || Yii::app()->user->checkAccess('workOrderReport')
                            || Yii::app()->user->checkAccess('certificateReport')
                            || Yii::app()->user->checkAccess('transactionOrderReport')
                            || Yii::app()->user->checkAccess('saleInvoiceReport')
                            || Yii::app()->user->checkAccess('purchaseOrderReport')
                            || Yii::app()->user->checkAccess('receiveReport')
                            || Yii::app()->user->checkAccess('purchaseInvoiceReport')
                            || Yii::app()->user->checkAccess('purchasePaymentReport')
                            || Yii::app()->user->checkAccess('purchaseAccessoriesReport')
                        ),
                        array('label' => 'Login', 'url' => array('/site/login'), 'visible' => Yii::app()->user->isGuest),
                        array('label' => 'Logout (' . Yii::app()->user->name . ')', 'url' => array('/site/logout'), 'visible' => !Yii::app()->user->isGuest, 'itemOptions' => array('style' => 'float: right')),
                    )
                )); ?>
            </div><!-- mainmenu -->
            <?php if (isset($this->breadcrumbs)): ?>
                <?php
                $this->widget('zii.widgets.CBreadcrumbs', array(
                    'links' => $this->breadcrumbs,
                ));
                ?><!-- breadcrumbs -->
            <?php endif ?>

            <?php echo $content; ?>

            <div class="clear"></div>

            <div id="footer">
                Copyright &copy; <?php echo date('Y'); ?> by PT. Kanetsu Tekno Indonesia.<br/>
                All Rights Reserved. Powered by <?php echo CHtml::link('BloomingTech', 'http://www.bloomingtech.com'); ?>
            </div><!-- footer -->

        </div><!-- page -->

    </body>
</html>
