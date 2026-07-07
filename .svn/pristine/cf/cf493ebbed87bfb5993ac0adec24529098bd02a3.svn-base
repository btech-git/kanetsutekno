<?php

class ExpenseController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('expenseCreate') || Yii::app()->user->checkAccess('expenseEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('expenseCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('expenseEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = ExpenseHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($expense) {
        if (isset($_POST['ExpenseHeader'])) {
            $expense->header->attributes = $_POST['ExpenseHeader'];
        }
        if (isset($_POST['ExpenseDetail'])) {
            foreach ($_POST['ExpenseDetail'] as $i => $item) {
                if (isset($expense->details[$i]))
                    $expense->details[$i]->attributes = $item;
                else {
                    $detail = new ExpenseDetail();
                    $detail->attributes = $item;
                    $expense->details[] = $detail;
                }
            }
            if (count($_POST['ExpenseDetail']) < count($expense->details))
                array_splice($expense->details, $i + 1);
        }
        else
            $expense->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $expense = new Expense(new ExpenseHeader(), array());
        else {
            $expenseHeader = $this->loadModel($id);
            $expense = new Expense($expenseHeader, $expenseHeader->expenseDetails);
        }

        return $expense;
    }

    public function actionCreate() {
        $expense = $this->instantiate(null);
        $expense->header->admin_id = Yii::app()->user->id;

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->search();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        if (isset($_POST['Submit'])) {
            $this->loadState($expense);
            $expense->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($expense->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($expense->header->date)));

            if ($expense->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $expense->header->id));
            }
        }

        $this->render('create', array(
            'expense' => $expense,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider,
        ));
    }

    public function actionView($id) {
        $expense = $this->loadModel($id);

        $account = $expense->account(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('expense_header_id', $expense->id);
        $detailsDataProvider = new CActiveDataProvider('ExpenseDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($expense->expenseDetails),
            ),
        ));

        $this->render('view', array(
            'expense' => $expense,
            'account' => $account,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $expense = $this->loadModel($id);

        $account = $expense->account(array('scopes' => 'resetScope'));

        $this->render('memo', array(
            'expense' => $expense,
            'account' => $account,
        ));
    }

    public function actionAdmin() {
        $expense = Search::bind(new ExpenseHeader('search'), isset($_GET['ExpenseHeader']) ? $_GET['ExpenseHeader'] : array());

        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';
        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $expense->resetScope()->search();

        $dataProvider->criteria->with = array(
            'account:resetScope',
        );

        $dataProvider->criteria->order = 't.date DESC';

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

        $this->render('admin', array(
            'expense' => $expense,
            'dataProvider' => $dataProvider,
            'date' => $date,
        ));
    }

    public function actionUpdate($id) {
        $expense = $this->instantiate($id);

        $expense->header->admin_id = 1;//Yii::app()->user->id;

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->search();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        $details = array();
        foreach ($expense->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $expense->details = $details;

        if (isset($_POST['Submit'])) {
            $this->loadState($expense);
            if ($expense->save(Yii::app()->db))
                    $this->redirect(array('view', 'id' => $expense->header->id));
        }

        $this->render('update', array(
            'expense' => $expense,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider,
        ));
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);
            $this->loadState($expense);

            $accountId = isset($_POST['AccountId']) ? $_POST['AccountId'] : '';
            if (!empty($accountId))
                $expense->addDetail($accountId);

            $this->renderPartial('_detail', array(
                'expense' => $expense,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);
            $this->loadState($expense);

            $expense->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'expense' => $expense,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);
            $this->loadState($expense);

            $object = array(
                'amount' => Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($expense->details[$index], 'amount')),
                'total' => Yii::app()->numberFormatter->format('#,##0.00', $expense->total),
            );

            echo CJSON::encode($object);
        }
    }

}