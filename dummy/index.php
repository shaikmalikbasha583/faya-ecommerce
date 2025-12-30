<?php

$MERCHANT_KEY = "xClyb6Du";
$SALT = "YBFCS6XPYw";
// Merchant Key and Salt as provided by Payu.

$PAYU_BASE_URL = "https://sandboxsecure.payu.in";		// For Sandbox Mode

//$PAYU_BASE_URL = "https://secure.payu.in";			// For Production Mode

$action = '';

$posted = array();
if(!empty($_POST)) {
    //print_r($_POST);
  foreach($_POST as $key => $value) {    
    $posted[$key] = $value; 
	
  }
}

$formError = 0;

if(empty($posted['txnid'])) {
  // Generate random transaction id
  $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
} else {
  $txnid = $posted['txnid'];
}
$hash = '';
// Hash Sequence
$hashSequence = "key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5|udf6|udf7|udf8|udf9|udf10";
if(empty($posted['hash']) && sizeof($posted) > 0) {
  if(
          empty($posted['key'])
          || empty($posted['txnid'])
          || empty($posted['amount'])
          || empty($posted['firstname'])
          || empty($posted['email'])
          || empty($posted['phone'])
          || empty($posted['productinfo'])
          || empty($posted['surl'])
          || empty($posted['furl'])
		  || empty($posted['service_provider'])
  ) {
    $formError = 1;
  } else {
    //$posted['productinfo'] = json_encode(json_decode('[{"name":"tutionfee","description":"","value":"500","isRequired":"false"},{"name":"developmentfee","description":"monthly tution fee","value":"1500","isRequired":"false"}]'));
	$hashVarsSeq = explode('|', $hashSequence);
    $hash_string = '';	
	foreach($hashVarsSeq as $hash_var) {
      $hash_string .= isset($posted[$hash_var]) ? $posted[$hash_var] : '';
      $hash_string .= '|';
    }

    $hash_string .= $SALT;


    $hash = strtolower(hash('sha512', $hash_string));
    $action = $PAYU_BASE_URL . '/_payment';
  }
} elseif(!empty($posted['hash'])) {
  $hash = $posted['hash'];
  $action = $PAYU_BASE_URL . '/_payment';
}
?>
<!DOCTYPE html> 
<html>
<head>
	<title></title>
	  <script>
	    var hash = '<?php echo $hash ?>';
	    function submitPayuForm() {
	      if(hash == '') {
	        return;
	      }
	      var payuForm = document.forms.payuForm;
	      payuForm.submit();
	    }
	  </script>
    
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

      <script type="text/javascript" src="js/jquery.min.js"></script>

      <script type="text/javascript" src="js/root.js"></script>

      <script type="text/javascript" src="js/materialize.min.js"></script>

      <script type="text/javascript" src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
</head>
<body onload="submitPayuForm()" style="background-color: #ccc;">
	<div class="container" style="margin-top: 40px;border-radius: 10px; background-color: #fff">
		<h1 align="center">Pay U Form</h1>
		<?php if($formError) { ?>
	
	      <p style="color:red">Please fill all mandatory fields.</p>
	      <br/>
	      <br/>
    	<?php } ?>
    	<form action="<?php echo $action; ?>" method="post" name="payuForm">
	      <input type="hidden" name="key" value="<?php echo $MERCHANT_KEY ?>" />
	      <input type="hidden" name="hash" value="<?php echo $hash ?>"/>
	      <input type="hidden" name="txnid" value="<?php echo $txnid ?>" />
	      <input type="hidden" name="success" value="<?php echo $txnid ?>" />
	      <input type="hidden" name="failure" value="<?php echo $txnid ?>" />
	      <div class="row">
	      	<div class="col s6 offset-s3 center" align="center" style="border:2px solid #ccc;">
	      		<table class="highlight centered bordered" border="1" align="center" width="600">
			      	<tbody>
			      		<tr>
			      			<td>Amount</td>
			      			<td>200<input type="hidden" name="amount" value="111"></td>
			      		</tr>
			      		<tr>
			      			<td>Name</td>
			      			<td>malik<input type="hidden" name="firstname" value="Shaik Malik Basha"></td>
			      		</tr>
			      		<tr>
			      			<td>Email</td>
			      			<td>shaik@gmail.com<input type="hidden" name="email" value="shaik@gmail.com"></td>
			      		</tr>
			      		<tr>
			      			<td>Phone</td>
			      			<td>9010014160<input type="hidden" name="phone" value="1234567890"></td>
			      		</tr>
			      		<tr>
			      			<td>Info</td>
			      			<td>uflgflutfiu gf<input type="hidden" name="productinfo" value="Good Product"></td>
			      		</tr>
			      <input type="hidden" name="surl" value="http://localhost/faya/dummy/success.php">
			      <input type="hidden" name="furl" value="http://localhost/faya/dummy/failure.php">
			      <input type="hidden" name="service_provider" value="payu_paisa" size="64" />
			      <tr>
			      	<td colspan="2" align="center">
			      		<input type="submit" value="Proceed" class="btn btn-small green" />
			      	</td>
			      </tr>
			      	</tbody>
			      </table>
	      	</div>
	      </div>
			    <br> 
		</form>	     
	</div>
</body>
</html>