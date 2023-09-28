<?php
/*
File Name functions.php
Dir: /inc/
Author: Hamza khan (magic.ha2001@gmail.com)
Desc: Main functions file
*/

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);



date_default_timezone_set("Asia/Karachi");
session_start();

$default_timezone = new DateTime("now", new DateTimeZone('Asia/Karachi'));


// check session
function CheckSession(){

    if ( !isset($_SESSION['UseriD']) || empty($_SESSION['UseriD']) || !isset($_SESSION['UserName']) || empty($_SESSION['UserName']) || !isset($_SESSION['UserType']) || empty($_SESSION['UserType']) || !isset($_SESSION['UserStatus']) || empty($_SESSION['UserStatus']) ) {
        return false;
        $_SESSION = array();
        session_destroy();
    }else{
        return true;
    }

}


//Module permission check
function module_permission($conn, $premcol, $premmodule){

    $user_id = $_SESSION['UseriD'];
    $sql = "SELECT {$premcol} FROM module_permission_settings_tbl WHERE user_id = ? AND module_name = '{$premmodule}'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $PermCheck);
    mysqli_stmt_fetch($stmt);

    if ($PermCheck == "Yes") {
        return true;
    }

    if ($PermCheck == "No") {
        return false;
    }
    mysqli_stmt_close($stmt);

}

//get companies list
function fill_companies_list($conn)
{
	$query = "SELECT * FROM companies_tbl ORDER BY id ASC";
	$statement = $conn->prepare($query);
	$statement->execute();
	$output = '';
	$resultSet = $statement->get_result();
    $data = $resultSet->fetch_all(MYSQLI_ASSOC);

	foreach($data as $row)
	{
		$output .= '<option value="'.$row["company_name"].'">'.$row["company_name"].'</option>';
	}
	return $output;
}

function fill_companies_list_with_id($conn)
{
	$query = "SELECT * FROM companies_tbl ORDER BY id ASC";
	$statement = $conn->prepare($query);
	$statement->execute();
	$output = '';
	$resultSet = $statement->get_result();
    $data = $resultSet->fetch_all(MYSQLI_ASSOC);

	foreach($data as $row)
	{
		$output .= '<option value="'.$row["company_id"].'">'.$row["company_name"].'</option>';
	}
	return $output;
}

//get departments list
function fill_departments_list($conn)
{
	$query = "SELECT * FROM departments_tbl ORDER BY id ASC";
	$statement = $conn->prepare($query);
	$statement->execute();
	$output = '';
	$resultSet = $statement->get_result();
    $data = $resultSet->fetch_all(MYSQLI_ASSOC);

	foreach($data as $row)
	{
		$output .= '<option value="'.$row["department_name"].'">'.$row["department_name"].'</option>';
	}
	return $output;
}

function fill_departments_list_with_id($conn)
{
	$query = "SELECT * FROM departments_tbl ORDER BY id ASC";
	$statement = $conn->prepare($query);
	$statement->execute();
	$output = '';
	$resultSet = $statement->get_result();
    $data = $resultSet->fetch_all(MYSQLI_ASSOC);

	foreach($data as $row)
	{
		$output .= '<option value="'.$row["department_id"].'">'.$row["department_name"].'</option>';
	}
	return $output;
}

function fill_employees_with_id($conn)
{
	$query = "SELECT * FROM employee_tbl WHERE user_status = 'Active' ORDER BY id ASC";
	$statement = $conn->prepare($query);
	$statement->execute();
	$output = '';
	$resultSet = $statement->get_result();
    $data = $resultSet->fetch_all(MYSQLI_ASSOC);

	foreach($data as $row)
	{
		$output .= '<option value="'.$row["user_id"].'">'.$row["full_name"].'</option>';
	}
	return $output;
}






function generate_user_id() {
	$letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
	$randomNum=substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, 6);
	$numbers = rand(100, 900);
	$prefix = "EMS-UiD-";
	$sufix = $letters[rand(0, 25)];
	$lsufix = round(microtime(true));
	$user_id = $prefix . $numbers . $randomNum; //uid created

	return $user_id;
}

function send_whatsapp($message){
    $phone="+923060482631";  // Enter your phone number here
    $apikey="434873";       // Enter your personal apikey received in step 3 above

    $url='https://api.callmebot.com/whatsapp.php?source=php&phone='.$phone.'&text='.urlencode($message).'&apikey='.$apikey;

    if($ch = curl_init($url))
    {
        curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $html = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // echo "Output:".$html;  // you can print the output for troubleshooting
        curl_close($ch);
        return (int) $status;
    }
    else
    {
        return false;
    }
}


function getUserIP()
{
    // Get real visitor IP behind CloudFlare network
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
              $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
              $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    $client  = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote  = $_SERVER['REMOTE_ADDR'];

    if(filter_var($client, FILTER_VALIDATE_IP))
    {
        $ip = $client;
    }
    elseif(filter_var($forward, FILTER_VALIDATE_IP))
    {
        $ip = $forward;
    }
    else
    {
        $ip = $remote;
    }

    return $ip;
}


function getDistance($latitude1, $longitude1, $latitude2, $longitude2) {
    $earth_radius = 6371;

    $dLat = deg2rad($latitude2 - $latitude1);
    $dLon = deg2rad($longitude2 - $longitude1);

    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * asin(sqrt($a));
    $d = $earth_radius * $c;

    return $d;
  }


function get_emp_data($conn, $user_id, $col){

    //prepared sql for employee_tbl
    $sql_employee_tbl = "SELECT * FROM employee_tbl WHERE user_id=?";
    $stmt_sql_employee_tbl = $conn->prepare($sql_employee_tbl);
    $stmt_sql_employee_tbl->bind_param("s", $user_id);
    $stmt_sql_employee_tbl->execute();
    $result_sql_employee_tbl = $stmt_sql_employee_tbl->get_result()->fetch_all(MYSQLI_ASSOC);
    foreach ($result_sql_employee_tbl as $row) {
    }

    $output = $row[''.$col.''];
    return $output;
}

function formatcurrency($floatcurr, $curr = "USD"){
    $currencies['ARS'] = array(2,',','.');          //  Argentine Peso
    $currencies['AMD'] = array(2,'.',',');          //  Armenian Dram
    $currencies['AWG'] = array(2,'.',',');          //  Aruban Guilder
    $currencies['AUD'] = array(2,'.',' ');          //  Australian Dollar
    $currencies['BSD'] = array(2,'.',',');          //  Bahamian Dollar
    $currencies['BHD'] = array(3,'.',',');          //  Bahraini Dinar
    $currencies['BDT'] = array(2,'.',',');          //  Bangladesh, Taka
    $currencies['BZD'] = array(2,'.',',');          //  Belize Dollar
    $currencies['BMD'] = array(2,'.',',');          //  Bermudian Dollar
    $currencies['BOB'] = array(2,'.',',');          //  Bolivia, Boliviano
    $currencies['BAM'] = array(2,'.',',');          //  Bosnia and Herzegovina, Convertible Marks
    $currencies['BWP'] = array(2,'.',',');          //  Botswana, Pula
    $currencies['BRL'] = array(2,',','.');          //  Brazilian Real
    $currencies['BND'] = array(2,'.',',');          //  Brunei Dollar
    $currencies['CAD'] = array(2,'.',',');          //  Canadian Dollar
    $currencies['KYD'] = array(2,'.',',');          //  Cayman Islands Dollar
    $currencies['CLP'] = array(0,'','.');           //  Chilean Peso
    $currencies['CNY'] = array(2,'.',',');          //  China Yuan Renminbi
    $currencies['COP'] = array(2,',','.');          //  Colombian Peso
    $currencies['CRC'] = array(2,',','.');          //  Costa Rican Colon
    $currencies['HRK'] = array(2,',','.');          //  Croatian Kuna
    $currencies['CUC'] = array(2,'.',',');          //  Cuban Convertible Peso
    $currencies['CUP'] = array(2,'.',',');          //  Cuban Peso
    $currencies['CYP'] = array(2,'.',',');          //  Cyprus Pound
    $currencies['CZK'] = array(2,'.',',');          //  Czech Koruna
    $currencies['DKK'] = array(2,',','.');          //  Danish Krone
    $currencies['DOP'] = array(2,'.',',');          //  Dominican Peso
    $currencies['XCD'] = array(2,'.',',');          //  East Caribbean Dollar
    $currencies['EGP'] = array(2,'.',',');          //  Egyptian Pound
    $currencies['SVC'] = array(2,'.',',');          //  El Salvador Colon
    $currencies['ATS'] = array(2,',','.');          //  Euro
    $currencies['BEF'] = array(2,',','.');          //  Euro
    $currencies['DEM'] = array(2,',','.');          //  Euro
    $currencies['EEK'] = array(2,',','.');          //  Euro
    $currencies['ESP'] = array(2,',','.');          //  Euro
    $currencies['EUR'] = array(2,',','.');          //  Euro
    $currencies['FIM'] = array(2,',','.');          //  Euro
    $currencies['FRF'] = array(2,',','.');          //  Euro
    $currencies['GRD'] = array(2,',','.');          //  Euro
    $currencies['IEP'] = array(2,',','.');          //  Euro
    $currencies['ITL'] = array(2,',','.');          //  Euro
    $currencies['LUF'] = array(2,',','.');          //  Euro
    $currencies['NLG'] = array(2,',','.');          //  Euro
    $currencies['PTE'] = array(2,',','.');          //  Euro
    $currencies['GHC'] = array(2,'.',',');          //  Ghana, Cedi
    $currencies['GIP'] = array(2,'.',',');          //  Gibraltar Pound
    $currencies['GTQ'] = array(2,'.',',');          //  Guatemala, Quetzal
    $currencies['HNL'] = array(2,'.',',');          //  Honduras, Lempira
    $currencies['HKD'] = array(2,'.',',');          //  Hong Kong Dollar
    $currencies['HUF'] = array(0,'','.');           //  Hungary, Forint
    $currencies['ISK'] = array(0,'','.');           //  Iceland Krona
    $currencies['INR'] = array(2,'.',',');          //  Indian Rupee
    $currencies['IDR'] = array(2,',','.');          //  Indonesia, Rupiah
    $currencies['IRR'] = array(2,'.',',');          //  Iranian Rial
    $currencies['JMD'] = array(2,'.',',');          //  Jamaican Dollar
    $currencies['JPY'] = array(0,'',',');           //  Japan, Yen
    $currencies['JOD'] = array(3,'.',',');          //  Jordanian Dinar
    $currencies['KES'] = array(2,'.',',');          //  Kenyan Shilling
    $currencies['KWD'] = array(3,'.',',');          //  Kuwaiti Dinar
    $currencies['LVL'] = array(2,'.',',');          //  Latvian Lats
    $currencies['LBP'] = array(0,'',' ');           //  Lebanese Pound
    $currencies['LTL'] = array(2,',',' ');          //  Lithuanian Litas
    $currencies['MKD'] = array(2,'.',',');          //  Macedonia, Denar
    $currencies['MYR'] = array(2,'.',',');          //  Malaysian Ringgit
    $currencies['MTL'] = array(2,'.',',');          //  Maltese Lira
    $currencies['MUR'] = array(0,'',',');           //  Mauritius Rupee
    $currencies['MXN'] = array(2,'.',',');          //  Mexican Peso
    $currencies['MZM'] = array(2,',','.');          //  Mozambique Metical
    $currencies['NPR'] = array(2,'.',',');          //  Nepalese Rupee
    $currencies['ANG'] = array(2,'.',',');          //  Netherlands Antillian Guilder
    $currencies['ILS'] = array(2,'.',',');          //  New Israeli Shekel
    $currencies['TRY'] = array(2,'.',',');          //  New Turkish Lira
    $currencies['NZD'] = array(2,'.',',');          //  New Zealand Dollar
    $currencies['NOK'] = array(2,',','.');          //  Norwegian Krone
    $currencies['PKR'] = array(2,'.',',');          //  Pakistan Rupee
    $currencies['PEN'] = array(2,'.',',');          //  Peru, Nuevo Sol
    $currencies['UYU'] = array(2,',','.');          //  Peso Uruguayo
    $currencies['PHP'] = array(2,'.',',');          //  Philippine Peso
    $currencies['PLN'] = array(2,'.',' ');          //  Poland, Zloty
    $currencies['GBP'] = array(2,'.',',');          //  Pound Sterling
    $currencies['OMR'] = array(3,'.',',');          //  Rial Omani
    $currencies['RON'] = array(2,',','.');          //  Romania, New Leu
    $currencies['ROL'] = array(2,',','.');          //  Romania, Old Leu
    $currencies['RUB'] = array(2,',','.');          //  Russian Ruble
    $currencies['SAR'] = array(2,'.',',');          //  Saudi Riyal
    $currencies['SGD'] = array(2,'.',',');          //  Singapore Dollar
    $currencies['SKK'] = array(2,',',' ');          //  Slovak Koruna
    $currencies['SIT'] = array(2,',','.');          //  Slovenia, Tolar
    $currencies['ZAR'] = array(2,'.',' ');          //  South Africa, Rand
    $currencies['KRW'] = array(0,'',',');           //  South Korea, Won
    $currencies['SZL'] = array(2,'.',', ');         //  Swaziland, Lilangeni
    $currencies['SEK'] = array(2,',','.');          //  Swedish Krona
    $currencies['CHF'] = array(2,'.','\'');         //  Swiss Franc
    $currencies['TZS'] = array(2,'.',',');          //  Tanzanian Shilling
    $currencies['THB'] = array(2,'.',',');          //  Thailand, Baht
    $currencies['TOP'] = array(2,'.',',');          //  Tonga, Paanga
    $currencies['AED'] = array(2,'.',',');          //  UAE Dirham
    $currencies['UAH'] = array(2,',',' ');          //  Ukraine, Hryvnia
    $currencies['USD'] = array(2,'.',',');          //  US Dollar
    $currencies['VUV'] = array(0,'',',');           //  Vanuatu, Vatu
    $currencies['VEF'] = array(2,',','.');          //  Venezuela Bolivares Fuertes
    $currencies['VEB'] = array(2,',','.');          //  Venezuela, Bolivar
    $currencies['VND'] = array(0,'','.');           //  Viet Nam, Dong
    $currencies['ZWD'] = array(2,'.',' ');          //  Zimbabwe Dollar



    if (!function_exists('formatinr'))   {
        function formatinr($input){
            //CUSTOM FUNCTION TO GENERATE ##,##,###.##
            $dec = "";
            $pos = strpos($input, ".");
            if ($pos === false){
                //no decimals
            } else {
                //decimals
                $dec = substr(round(substr($input,$pos),2),1);
                $input = substr($input,0,$pos);
            }
            $num = substr($input,-3); //get the last 3 digits
            $input = substr($input,0, -3); //omit the last 3 digits already stored in $num
            while(strlen($input) > 0) //loop the process - further get digits 2 by 2
            {
                $num = substr($input,-2).",".$num;
                $input = substr($input,0,-2);
            }
            return $num . $dec;
        }
      }



    if ($curr == "INR"){
        return formatinr($floatcurr);
    } else {
        return number_format($floatcurr,$currencies[$curr][0],$currencies[$curr][1],$currencies[$curr][2]);
    }
}


function ordinal($number) {
    $ends = array('th','st','nd','rd','th','th','th','th','th','th');
    if ((($number % 100) >= 11) && (($number%100) <= 13))
        return $number. 'th';
    else
        return $number. $ends[$number % 10];
}


function generate_wpr_id() {
	$letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
	$randomNum=substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, 6);
	$numbers = rand(100, 900);
	$prefix = "WPR-";
	$sufix = $letters[rand(0, 25)];
	$lsufix = round(microtime(true));
	$wpr_id = $prefix . $numbers . $randomNum; //uid created

	return $wpr_id;
}


function generate_company_id() {
	$letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
	$randomNum=substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, 6);
	$numbers = rand(100, 900);
	$prefix = "CiD-";
	$sufix = $letters[rand(0, 25)];
	$lsufix = round(microtime(true));
	$cid_id = $prefix . $numbers . $randomNum; //uid created

	return $cid_id;
}

function generate_department_id() {
	$letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
	$randomNum=substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, 6);
	$numbers = rand(100, 900);
	$prefix = "DiD-";
	$sufix = $letters[rand(0, 25)];
	$lsufix = round(microtime(true));
	$did_id = $prefix . $numbers . $randomNum; //uid created

	return $did_id;
}

function generate_atten_id() {
	$letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
	$randomNum=substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, 6);
	$numbers = rand(100, 900);
	$prefix = "AiD-";
	$sufix = $letters[rand(0, 25)];
	$lsufix = round(microtime(true));
	$atten_id = $prefix . $numbers . $randomNum; //uid created

	return $atten_id;
}


?>
