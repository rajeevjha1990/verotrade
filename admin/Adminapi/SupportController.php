<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/CurrencyModel.php';

class SupportController extends BaseController
{
  private $currencyModel;

  public function __construct($db)
  {
    parent::__construct($db);
    $this->currencyModel = new CurrencyModel($db);
  }
/*Ui/form/list calling function*/
  public function priceConvertorFormDeposite()
  {
    $loggedAdmin = $this->getLoggedAdmin();
    $currencies = $this->currencyModel->getAllCurrencies();
    $exchangesvalues = $this->currencyModel->getAllExchangesValue();
    $success = "";
    if (!empty($_SESSION['success'])) {
        $success = $_SESSION['success'];
        unset($_SESSION['success']);
    }
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/priceconvertor.php';
    include __DIR__ . "/../includes/footer.php";
  }
  /*Function for acction*/
public function convertPrice()
{
    $errors = [];
    $success = "";
    $currencies = $this->currencyModel->getAllCurrencies();
    $loggedAdmin = $this->getLoggedAdmin();

    $currency = trim($_POST['currency'] ?? '');
    $exchange_rate = trim($_POST['exchange_rate'] ?? '');
    $min_amount = trim($_POST['min_amount'] ?? '');
    $max_amount = trim($_POST['max_amount'] ?? '');
    $fixed_charge = trim($_POST['fixed_charge'] ?? '');
    $percentage_charge = trim($_POST['percentage_charge'] ?? '');
    $deposit_instruction = trim($_POST['deposit_instruction'] ?? '');
    $charge_type = trim($_POST['charge_type'] ?? 'fixed'); // default fixed

    // ===== Validation =====
    if (!$currency) $errors[] = "Currency is required.";
    if ($exchange_rate === '' || !is_numeric($exchange_rate)) $errors[] = "Exchange rate is required and must be a number.";
    if ($min_amount === '' || !is_numeric($min_amount)) $errors[] = "Minimum amount is required and must be a number.";
    if ($max_amount === '' || !is_numeric($max_amount)) $errors[] = "Maximum amount is required and must be a number.";

    // Validate charge based on selected type
    if ($charge_type === 'fixed') {
        if ($fixed_charge === '' || !is_numeric($fixed_charge)) $errors[] = "Fixed charge is required and must be a number.";
        if ($fixed_charge < 0) $errors[] = "Fixed charge cannot be negative.";
    } elseif ($charge_type === 'percentage') {
        if ($percentage_charge === '' || !is_numeric($percentage_charge)) $errors[] = "Percentage charge is required and must be a number.";
        if ($percentage_charge < 0 || $percentage_charge > 100) $errors[] = "Percentage charge must be between 0 and 100.";
    } else {
        $errors[] = "Invalid charge type selected.";
    }

    // Additional checks
    if ($exchange_rate < 0) $errors[] = "Exchange rate cannot be negative.";
    if ($min_amount < 0) $errors[] = "Minimum amount cannot be negative.";
    if ($max_amount < 0) $errors[] = "Maximum amount cannot be negative.";
    if (is_numeric($min_amount) && is_numeric($max_amount) && $min_amount > $max_amount) $errors[] = "Minimum amount cannot be greater than maximum amount.";

    // ===== Insert Only If No Errors =====
    if (empty($errors)) {
        $data = array(
            'cv_currency' => $currency,
            'cv_rate' => $exchange_rate,
            'cv_minimum' => $min_amount,
            'cv_maximum' => $max_amount,
            'cv_fixed_charge' => $charge_type === 'fixed' ? $fixed_charge : 0,
            'cv_percent_charge' => $charge_type === 'percentage' ? $percentage_charge : 0,
            'cv_description' => $deposit_instruction
        );

        $resp = $this->currencyModel->insertConvertor($data);

        if (is_array($resp) && isset($resp['error'])) {
            $errors[] = $resp['error'];
          header("Location: index.php?action=priceConvertorFormDeposite");
        } elseif ($resp) {
            $_SESSION['success'] = "Currency converter saved successfully!";
            header("Location: index.php?action=priceConvertorFormDeposite");
            exit;
        } else {
            $errors[] = "Insert Failed! Please try again.";
        }
    }

    // ===== Load View =====
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/priceconvertor.php';
    include __DIR__ . "/../includes/footer.php";
}


public function priceConvertorFormWithdrawal()
  {
    $currencies = $this->currencyModel->getAllCurrencies();
    $exchangesvalues = $this->currencyModel->getAllExchangesValueWithdrawal();
        $success = "";
    if (!empty($_SESSION['success'])) {
        $success = $_SESSION['success'];
        unset($_SESSION['success']);
    }
    $loggedAdmin = $this->getLoggedAdmin();
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/priceconvertorwithdrawal.php';
    include __DIR__ . "/../includes/footer.php";
  }
public function convertPriceWithdrawal()
{
    $errors = [];
    $success = "";
    $currencies = $this->currencyModel->getAllCurrencies();

    $currency = trim($_POST['currency']);
    $exchange_rate = trim($_POST['exchange_rate']);
    $min_amount = trim($_POST['min_amount']);
    $max_amount = trim($_POST['max_amount']);
    $fixed_charge = trim($_POST['fixed_charge']?? '');
    $percentage_charge = trim($_POST['percentage_charge']?? '');
    $deposit_instruction = trim($_POST['deposit_instruction']);
    $charge_type = trim($_POST['charge_type']); // get radio value

    // ===== Validation =====
    if (!$currency)
        $errors[] = "Currency is required.";

    if ($exchange_rate === '' || !is_numeric($exchange_rate))
        $errors[] = "Exchange rate is required and must be a number.";

    if ($min_amount === '' || !is_numeric($min_amount))
        $errors[] = "Minimum amount is required and must be a number.";

    if ($max_amount === '' || !is_numeric($max_amount))
        $errors[] = "Maximum amount is required and must be a number.";

    // Validate charge type
    if ($charge_type === 'fixed') {
        if ($fixed_charge === '' || !is_numeric($fixed_charge))
            $errors[] = "Fixed charge is required and must be a number.";
        if ($fixed_charge < 0)
            $errors[] = "Fixed charge cannot be negative.";
        $percentage_charge = 0; // not used
    } elseif ($charge_type === 'percentage') {
        if ($percentage_charge === '' || !is_numeric($percentage_charge))
            $errors[] = "Percentage charge is required and must be a number.";
        if ($percentage_charge < 0 || $percentage_charge > 100)
            $errors[] = "Percentage charge must be between 0 and 100.";
        $fixed_charge = 0; // not used
    } else {
        $errors[] = "Charge type is required.";
    }

    if ($exchange_rate < 0)
        $errors[] = "Exchange rate cannot be negative.";

    if ($min_amount < 0)
        $errors[] = "Minimum amount cannot be negative.";

    if ($max_amount < 0)
        $errors[] = "Maximum amount cannot be negative.";

    if (is_numeric($min_amount) && is_numeric($max_amount) && $min_amount > $max_amount)
        $errors[] = "Minimum amount cannot be greater than maximum amount.";

    // ===== Insert Only If No Errors =====
    if (empty($errors)) {
        $data = array(
            'cw_currency' => $currency,
            'cw_rate' => $exchange_rate,
            'cw_minimum' => $min_amount,
            'cw_maximum' => $max_amount,
            'cw_fixed_charge' => $fixed_charge,
            'cw_percent_charge' => $percentage_charge,
            'cw_description' => $deposit_instruction
        );

        $resp = $this->currencyModel->insertConvertorwithdrawal($data);

        if (is_array($resp) && isset($resp['error'])) {
            $errors[] = $resp['error'];
          header("Location: index.php?action=priceConvertorFormDeposite");
        } elseif ($resp) {
            $_SESSION['success'] = "Currency converter saved successfully!";
            header("Location: index.php?action=priceConvertorFormDeposite");
            exit;
        } else {
            $errors[] = "Insert Failed! Please try again.";
        }
    }

    // ===== Load View =====
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/priceconvertor.php';
    include __DIR__ . "/../includes/footer.php";
}

public function exserver_updates()
  {
    $success = "";
    if (!empty($_SESSION['success'])) {
        $success = $_SESSION['success'];
        unset($_SESSION['success']);
    }
    $loggedAdmin = $this->getLoggedAdmin();
      include __DIR__ . "/../includes/header.php";
      include __DIR__ . "/../includes/sidebar.php";
      include __DIR__ . '/../views/exserver_update.php';
      include __DIR__ . "/../includes/footer.php";
  }
public function serverUpdate()
{
    $errors = [];
    $success = "";

    $orderid        = trim($_POST['orderid'] ?? '');
    $type           = trim($_POST['type'] ?? '');
    $size           = trim($_POST['size'] ?? '');
    $purchase_price = trim($_POST['purchase_price'] ?? '');
    $sl             = trim($_POST['sl'] ?? '');
    $tp             = trim($_POST['tp'] ?? '');
    $sale_price     = trim($_POST['sale_price'] ?? '');
    $commission     = trim($_POST['commission'] ?? '');
    $swap           = trim($_POST['swap'] ?? '');
    $profitloss     = trim($_POST['profitloss'] ?? '');
    $netProfit      = trim($_POST['netProfit'] ?? '');

    // ===== Validation =====
    if ($orderid === '')
        $errors[] = "Order ID is required.";
    if ($type === '')
        $errors[] = "Type is required.";
    if ($size === '' || !is_numeric($size))
        $errors[] = "Size is required and must be a number.";
    if ($purchase_price === '' || !is_numeric($purchase_price))
        $errors[] = "Purchase price is required and must be numeric.";
    if ($sale_price === '' || !is_numeric($sale_price))
        $errors[] = "Sale price is required and must be numeric.";
    if ($commission !== '' && !is_numeric($commission))
        $errors[] = "Commission must be numeric.";
    if ($swap !== '' && !is_numeric($swap))
        $errors[] = "Swap must be numeric.";
    if ($profitloss !== '' && !is_numeric($profitloss))
        $errors[] = "Profit/Loss must be numeric.";
    if ($netProfit !== '' && !is_numeric($netProfit))
        $errors[] = "Net Profit must be numeric.";

    // ===== Insert Only If No Errors =====
    if (empty($errors)) {
        $data = [
            'update_orderId'       => $orderid,
            'update_type'           => $type,
            'update_size'           => $size,
            'update_purchase_price' => $purchase_price,
            'update_sl'             => $sl,
            'update_tp'             => $tp,
            'update_sale_price'     => $sale_price,
            'update_commision'     => $commission,
            'update_swap'           => $swap,
            'update_profit_loss'         => $profitloss,
            'update_net_value'     => $netProfit
        ];

        $resp = $this->currencyModel->insertServerUpdate($data);

        if (is_array($resp) && isset($resp['error'])) {
            $errors[] = $resp['error'];  // DB/duplicate error
        } elseif ($resp) {
            $_SESSION['success'] = "Order saved successfully!";
            header("Location: index.php?action=exserver_updates");
            exit;
        } else {
            $errors[] = "Insert Failed! Please try again.";
        }
    }

    // ===== Load View =====
    $loggedAdmin = $this->getLoggedAdmin();
    include __DIR__ . "/../includes/header.php";
    include __DIR__ . "/../includes/sidebar.php";
    include __DIR__ . '/../views/exserver_update.php';
    include __DIR__ . "/../includes/footer.php";
}

}
?>
