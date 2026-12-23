<?php
/*
 * XPayClient 4.1.1.1 (PHP) — PHP 5.2 ~ 8.5 호환 수정본, UTF-8
 *
 * 토스페이먼츠 XPayClient 4.0.0.0 (PHP) 원본을 PHP 5.2 ~ 8.5 에서 동작하도록 고쳤습니다.
 * 통신 규격, 해시 계산, 응답 처리 방식은 원본과 같습니다. 주요 변경 사항:
 *   - __construct() 추가. PHP 8 은 클래스 이름과 같은 메서드를 생성자로 호출하지 않는다.
 *   - 중괄호 문자열 오프셋($s{0})을 대괄호($s[0])로 변경. PHP 8 에서 구문 오류
 *   - 상수 중복 정의 방지, 미정의 배열 키·변수 접근 방지 (PHP 8 경고)
 *   - trigger_error(E_USER_ERROR) 대신 예외. PHP 8.4 부터 deprecated
 *   - mcrypt 대신 openssl. mcrypt 는 PHP 7.2 에서 제거
 *   - $this-> 가 빠져 있던 메서드 호출 수정 (set_curl_error, IsAcceptLog). 원본은 이 경로에서 치명적 오류로 중단됐다.
 *   - 오류 보고(Report)가 원래 거래의 응답코드를 덮어쓰지 않도록 수정. aux_url 이 없으면 보고를 건너뛴다.
 *   - curl_close() 는 PHP 8 미만에서만 호출. PHP 8.5 부터 deprecated
 *   - output_UTF8 = 1 이면 로그의 응답 메시지도 UTF-8 로 기록
 *   - 파일 인코딩 EUC-KR → UTF-8, 닫는 태그(?>) 제거
 *
 * 4.1.1.0 변경 사항:
 *   - PHP 세션을 사용하지 않는다. 생성자에서 session_start() 를 호출하지 않고, 거래ID(LGD_TXID) 생성에 session_id() 와 세션 카운터를 쓰지 않는다.
 *   - 거래ID 생성 난수를 암호학적으로 안전한 난수로 변경. PHP 7 이상은 random_bytes(), PHP 5 는 /dev/urandom, 읽을 수 없으면 openssl_random_pseudo_bytes() 를 쓰고, 모두 없으면 예외
 *   - 거래ID 형식과 인증코드(LGD_AUTHCODE) 계산 방식은 그대로다.
 *
 * 4.1.1.1 변경 사항: PHP 5.2 ~ 5.3 호환 보완 (그 외 동작은 4.1.1.0 과 같다)
 *   - 거래ID 난수에 mcrypt_create_iv(MCRYPT_DEV_URANDOM) 를 보조 수단으로 추가. PHP 5.2 에서 open_basedir·safe_mode 로
 *     /dev/urandom 을 읽지 못해도 mcrypt 확장이 있으면 동작한다. 순서: random_bytes → /dev/urandom → mcrypt → openssl
 *   - close(): PHP_VERSION_ID(PHP 5.2.7+) 대신 version_compare() 사용
 *   - StringToHex(): hex2bin()(PHP 5.4+) 대신 pack("H*") 사용. 결과는 같다.
 *   - Aes128Ecb(): OPENSSL_RAW_DATA·OPENSSL_ZERO_PADDING 상수(PHP 5.4+)가 없으면 mcrypt 사용 (PHP 5.3 대응)
 *
 * 요구사항
 *   - 공통: curl 확장. curl 이 OpenSSL 1.0.1 이상(또는 NSS 3.15.1 이상)에 링크되어 있을 것 (TLS 1.2)
 *   - PHP 7.0 이상: 추가 조건 없음
 *   - PHP 5.3 ~ 5.6: /dev/urandom 읽기 가능, 또는 mcrypt·openssl 확장 중 하나
 *   - PHP 5.2: /dev/urandom 읽기 가능, 또는 mcrypt 확장 (Windows 는 지원하지 않는다)
 */
class XPayClient
{
	var $ch;
	var $debug = false;
	var	$bTest = false;
	var $error_msg;
	var $home_dir;
	var $mode;
	var $TX_ID;
	var	$MID;
	var $Auth_Code;
	var $config;
	var $Post = array();
	var	$response_json;
	var $response_array;
	var $response_code;
	var $response_msg;
	var	$log_file;
	var $err_label = array("FATAL","ERROR","WARN ","INFO ","DEBUG");
	var $INFO = array("LGD_TXID","LGD_AUTHCODE","LGD_MID","LGD_OID","LGD_TXNAME","LGD_PAYKEY","LGD_RESPCODE","LGD_RESPMSG");
	var $DEBUG = array("LGD_TXID","LGD_AUTHCODE","LGD_MID","LGD_TID","LGD_OID","LGD_PAYTYPE","LGD_PAYDATE","LGD_TXNAME","LGD_PAYKEY","LGD_RESPCODE","LGD_RESPMSG");
	function IsAcceptLog($ParamName,$LogLevel)
	{
	    if(LGD_LOG_DEBUG == $LogLevel)
	    {
	        if (in_array($ParamName,$this->DEBUG,true)) return true;
	    }
	    else if(LGD_LOG_INFO == $LogLevel)
	    {
	        if (in_array($ParamName,$this->INFO,true)) return true;
		}
	    return false;
	}
	function __construct($home_dir,$mode="real")
	{
		if(!function_exists('json_decode'))
		{
			function json_decode($content,$assoc=false)
			{
				require_once 'JSON.php';
				if ( $assoc )
				{
					$json = new Services_JSON(SERVICES_JSON_LOOSE_TYPE);
				}
				else 
				{
					$json = new Services_JSON;
				}
				return $json->decode($content);
			}
		}
		if (!defined("LGD_USER_AGENT"))
		{
			define("LGD_USER_AGENT","XPayClient (4.1.1.1/PHP)");
			define("LGD_LOG_FATAL",0);
			define("LGD_LOG_ERROR",1);
			define("LGD_LOG_WARN",2);
			define("LGD_LOG_INFO",3);
			define("LGD_LOG_DEBUG",4);
			define("LGD_ERR_NO_HOME_DIR","10001");
			define("LGD_ERR_NO_MALL_CONFIG","10002");
			define("LGD_ERR_NO_LGDACOM_CONFIG","10003");
			define("LGD_ERR_NO_MID","10004");
			define("LGD_ERR_OUT_OF_MEMORY","10005");
			define("LGD_ERR_NO_SECURE_PROTOCOLS","10007");
			define("LGD_ERR_HTTP_URL","20001");
			define("LGD_ERR_RESOLVE_HOST","20002");
			define("LGD_ERR_RESOLVE_PROXY","20003");
			define("LGD_ERR_CONNECT","20004");
			define("LGD_ERR_WRITE","20005");
			define("LGD_ERR_READ","20006");
			define("LGD_ERR_SEND","20007");
			define("LGD_ERR_RECV","20008");
			define("LGD_ERR_TIMEDOUT","20009");
			define("LGD_ERR_SSL","20101");
			define("LGD_ERR_CURL","20201");
			define("LGD_ERR_JSON_DECODE","40001");
		}
		$this->home_dir = $home_dir;
		if (!file_exists($home_dir)) 
		{
			$this->response_code = LGD_ERR_NO_HOME_DIR;
			$this->response_msg = "home_dir [".$home_dir."] does not exist";
			throw new Exception($this->response_msg);
		}
		else if (!file_exists($home_dir."/conf/mall.conf")) 
		{
			$this->response_code = LGD_ERR_NO_MALL_CONFIG;
			$this->response_msg = "config file [".$home_dir."/conf/mall.conf] does not exist";
			throw new Exception($this->response_msg);
		}
		else if (!file_exists($home_dir."/conf/lgdacom.conf")) 
		{
			$this->response_code = LGD_ERR_NO_LGDACOM_CONFIG;
			$this->response_msg = "config file [".$home_dir."/conf/lgdacom.conf] does not exist";
			throw new Exception($this->response_msg);
		}
		$array1 = parse_ini_file($home_dir . "/conf/mall.conf");
		if (!is_array($array1))
		{
			$this->response_code = LGD_ERR_NO_MALL_CONFIG;
			$this->response_msg = "config file [".$home_dir."/conf/mall.conf] could not be parsed";
			throw new Exception($this->response_msg);
		}
		foreach($array1 as $name => $value)
		{
			$tempValue = $name;
			if( strpos($tempValue,"MID_") !== FALSE )
			{
				$tempValue = substr($tempValue,4,strlen($tempValue));
				$name = $tempValue;
				$temparray = array($name => $value);
				$array1 += $temparray;
				break;
			}
		}
		$array2 = parse_ini_file($home_dir . "/conf/lgdacom.conf");
		if (!is_array($array2))
		{
			$array2 = array();
		}
		// 설정 파일에 없는 항목은 기본값을 쓴다. (PHP 8 의 미정의 배열 키 경고 방지)
		$defaults = array(
			"server_id" => "01", "timeout" => 60, "log_dir" => $home_dir . "/log", "log_level" => 3,
			"verify_cert" => 1, "verify_host" => 1, "report_error" => 0, "output_UTF8" => 0,
			"auto_rollback" => 1, "default_secure_protocols" => "", "url" => "", "test_url" => "", "aux_url" => ""
		);
		$this->config = $array1 + $array2 + $defaults;
		$this->log_file = $this->config["log_dir"] . "/log_" . date("Ymd") . ".log";
		if (!file_exists($this->config["log_dir"])) 
		{
			// 원본은 "0777"(문자열)을 넘겨 10진수 777 로 처리됐다. 결제 로그 폴더이므로 0750 으로 만든다.
			@mkdir($this->config["log_dir"], 0750, true);
		}
		$this->log("XPayClient initialize [".$home_dir."] [".$mode."]", LGD_LOG_INFO);
		if (strtolower($mode) == "test") 
		{
			$this->bTest = true;
			$this->debug = false;
		}
		$this->init();
	}
	/** PHP 5.x 호환용. 이 메서드를 직접 호출하는 코드가 있어도 동작하도록 남겨 둔다. */
	function XPayClient($home_dir,$mode="real")
	{
		$this->__construct($home_dir, $mode);
	}
	function array_push_associative(&$arr) 
	{
		$ret = 0;
		$args = func_get_args();
		foreach ($args as $arg) 
		{
			if (is_array($arg)) 
			{
				foreach ($arg as $key => $value) 
				{
					$arr[$key] = $value;
					$ret++;
				}
			}
			else
			{
				$arr[$arg] = "";
			}
		}
		return $ret;
	}
	function init()
	{
		$this->ch = curl_init();
		curl_setopt($this->ch, CURLOPT_USERAGENT, LGD_USER_AGENT);
		curl_setopt($this->ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($this->ch, CURLOPT_ENCODING , 'gzip, deflate');
		if ($this->config["verify_cert"] == 0) 
		{
			curl_setopt($this->ch, CURLOPT_SSL_VERIFYPEER, 0);
			$this->log("Do not verify server Certificate", LGD_LOG_WARN);
		}
		if ($this->config["verify_host"] == 0) 
		{
			curl_setopt($this->ch, CURLOPT_SSL_VERIFYHOST, 0);
			$this->log("Do not verify host Domain", LGD_LOG_WARN);
		}
		// TLS 설정
		//; 512 (TLS1.1) , 2048 (TLS1.2) , 2560 (TLS1.0)
		//CURL_SSLVERSION_DEFAULT (0), CURL_SSLVERSION_TLSv1 (1), CURL_SSLVERSION_SSLv2 (2), 
		//CURL_SSLVERSION_SSLv3 (3), CURL_SSLVERSION_TLSv1_0 (4), CURL_SSLVERSION_TLSv1_1 (5) or CURL_SSLVERSION_TLSv1_2 (6). 
		if( $this->config['default_secure_protocols'] == "512" ) 
		{
			curl_setopt($this->ch, CURLOPT_SSLVERSION , 5 );
			//echo "default_secure_protocols = " . $this->config['default_secure_protocols'] . "<br>";
		}
		else if ( $this->config['default_secure_protocols'] == "2048" ) 
		{
			curl_setopt($this->ch, CURLOPT_SSLVERSION , 6 );
			//echo "default_secure_protocols = " . $this->config['default_secure_protocols'] . "<br>";
		}
		else if ( $this->config['default_secure_protocols'] == "2560" ) 
		{
			curl_setopt($this->ch, CURLOPT_SSLVERSION , 4 );
			//echo "default_secure_protocols = " . $this->config['default_secure_protocols'] . "<br>";
		}
		else 
		{
			curl_setopt($this->ch, CURLOPT_SSLVERSION , 0);
			//echo "default_secure_protocols = " . $this->config['default_secure_protocols'] . "<br>";
		}
		curl_setopt($this->ch, CURLOPT_CAINFO, $this->home_dir."/conf/ca-bundle.crt");
	}
	function Init_TX($MID)
	{
		if (!isset($this->config[$MID]) || $this->config[$MID] == null) 
		{
			$this->response_code = LGD_ERR_NO_MID;
			$this->response_msg = "Key for MID [".$MID."] does not exist in mall.conf";
			$this->log($this->response_msg, LGD_LOG_FATAL);
			return false;
		}
		$this->TX_ID = $this->Gen_TX_ID($MID);
		$this->MID = $MID;
		$this->Auth_Code = $this->Gen_Auth_Code($this->TX_ID, $MID);
		$this->Post = array("LGD_TXID" => $this->TX_ID,"LGD_AUTHCODE" => $this->Auth_Code,"LGD_MID" => $MID);
		return true;
	}
	function GenerateGUID()
	{
		if (function_exists('random_bytes'))
		{
			return strtoupper(bin2hex(random_bytes(16)));
		}
		$hex = "";
		$fp = @fopen('/dev/urandom', 'rb');
		if ($fp !== false)
		{
			$hex = bin2hex((string)fread($fp, 16));
			fclose($fp);
		}
		if (strlen($hex) == 32)
		{
			return strtoupper($hex);
		}
		// PHP 5.2 는 openssl_random_pseudo_bytes() 가 없다. mcrypt_create_iv() 는 /dev/urandom 을 OS 함수로 직접 열어
		// open_basedir·safe_mode 제한을 받지 않는다. Windows 는 PHP 5.3 부터 지원한다.
		if (function_exists('mcrypt_create_iv') && defined('MCRYPT_DEV_URANDOM')
			&& !(strtoupper(substr(PHP_OS, 0, 3)) == "WIN" && version_compare(PHP_VERSION, '5.3.0', '<')))
		{
			$bytes = @mcrypt_create_iv(16, MCRYPT_DEV_URANDOM);
			if ($bytes !== false && strlen(bin2hex($bytes)) == 32)
			{
				return strtoupper(bin2hex($bytes));
			}
		}
		$strong = false;
		$bytes = function_exists('openssl_random_pseudo_bytes') ? openssl_random_pseudo_bytes(16, $strong) : false;
		if ($bytes === false || $strong !== true)
		{
			$this->log("Secure random number generator is not available. Use PHP 7+, allow reading /dev/urandom, or enable the mcrypt or openssl extension", LGD_LOG_FATAL);
			throw new Exception("Secure random number generator is not available");
		}
		return strtoupper(bin2hex($bytes));
	}
	function Get_Unique()
	{
		return $this->GenerateGUID();
	}
	function Gen_TX_ID($MID)
	{
		$now = date("YmdHis");
		$header = $MID . "-" . $this->config['server_id'] . $now;
		$tx_id = $header . sha1($header.$this->Get_Unique());
		return $tx_id;
	}
	function Gen_Auth_Code($tx_id, $MID)
	{
		$auth_code = sha1($tx_id . $this->MertKey($MID));
		return $auth_code;
	}
	function Set($name, $value)
	{
		$this->Post[$name] = $value;
	}
	function Check_Auto_Rollback($errno)
	{
		//CURLE_OPERATION_TIMEDOUT 
		if ($errno == 28) return true;
		else return false;
	}
	function set_curl_error()
	{
		switch (curl_errno($this->ch)) 
		{
		case 1: // CURLE_UNSUPPORTED_PROTOCOL:
		case 3: // CURLE_URL_MALFORMAT:
			$this->response_code = LGD_ERR_HTTP_URL;
			$this->response_msg = "URL error";
			break;
		case 6: // CURLE_COULDNT_RESOLVE_HOST:
			$this->response_code = LGD_ERR_RESOLVE_HOST;
			$this->response_msg = "Resolve host error";
			break;
		case 5: // CURLE_COULDNT_RESOLVE_PROXY:
			$this->response_code = LGD_ERR_RESOLVE_PROXY;
			$this->response_msg = "Resolve proxy error";
			break;
		case 7: // CURLE_COULDNT_CONNECT:
			$this->response_code = LGD_ERR_CONNECT;
			$this->response_msg = "Could not connect error";
			break;
		case 23: // CURLE_WRITE_ERROR:
			$this->response_code = LGD_ERR_WRITE;
			$this->response_msg = "Write error";
			break;
		case 26: // CURLE_READ_ERROR:
			$this->response_code = LGD_ERR_READ;
			$this->response_msg = "Read error";
			break;
		case 55: // CURLE_SEND_ERROR:
			$this->response_code = LGD_ERR_SEND;
			$this->response_msg = "Send error";
			break;
		case 56: // CURLE_RECV_ERROR:
			$this->response_code = LGD_ERR_RECV;
			$this->response_msg = "Recv error";
			break;
		case 27: // CURLE_OUT_OF_MEMORY:
			$this->response_code = LGD_ERR_OUT_OF_MEMORY;
			$this->response_msg = "Out of memory error";
			break;
		case 28: // CURLE_OPERATION_TIMEDOUT :
			$this->response_code = LGD_ERR_TIMEDOUT;
			$this->response_msg = "Timeout error";
			break;
		case 35: // CURLE_SSL_CONNECT_ERROR:
		case 51: // CURLE_PEER_FAILED_VERIFICATION:
		case 53: // CURLE_SSL_ENGINE_NOTFOUND:
		case 54: // CURLE_SSL_ENGINE_SETFAILED:
		case 58: // CURLE_SSL_CERTPROBLEM:
		case 59: // CURLE_SSL_CIPHER:
		case 60: // CURLE_SSL_CACERT:
		case 64: // CURLE_USE_SSL_FAILED:
		case 66: // CURLE_SSL_ENGINE_INITFAILED:
		case 77: // CURLE_SSL_CACERT_BADFILE:
		case 80: // CURLE_SSL_SHUTDOWN_FAILED:
		case 82: // CURLE_SSL_CRL_BADFILE:
		case 83: // CURLE_SSL_ISSUER_ERROR:
			$this->response_code = LGD_ERR_SSL;
			$this->response_msg = "SSL error";
			break;
		default:
			$this->response_code = LGD_ERR_CURL;
			$this->response_msg = "CURL error";
			break;
		}
		$this->response_msg .= "; cURL error code = ".curl_errno($this->ch)." msg = ".curl_error($this->ch);
	}
	function TX($bRollbackOnError = true)
	{
		$bTX = true;
		$bRollback = false;
		$strRollbackReason = "";
		$bReporting = false;
		$bCheckURL = false;
		$strReportStatus = "";
		$strReportMsg = "";
		if ($bRollbackOnError) 
		{
			if ($this->config['auto_rollback'] == 0) $bRollbackOnError = false;
		}
		
		if ($this->bTest) $url = $this->config['test_url'];
		else $url = $this->config['url'];
		
		$Protocol = parse_url($url, PHP_URL_SCHEME);
		if($Protocol == "") 
		{
		    $url = "https://" . $url;
		    $bCheckURL = true;
		}
		else if($Protocol == "http") 
		{
		    $bCheckURL = false;
		}
		else if($Protocol == "https")
		{
		    $bCheckURL = true;
		}
		if($bCheckURL == true)
		{
		    $result = $this->send_post_data($url, $this->Post, null, $this->config['timeout']);
		}
		else
		{
		    $result = false;
		    $bRollback = false;
		    $bReporting = false;
		    $this->response_code = LGD_ERR_HTTP_URL;
		    $this->response_msg = "http protocol not supported.";
		    $this->log("TX failed: res code = ".$this->response_code."; msg = ". $this->response_msg, LGD_LOG_FATAL);
		}
		if ($result == false) 
		{
		    if($bCheckURL == true)
		    {
    			$bTX = false;
    			$this->set_curl_error();
    			$this->log("TX failed: res code = ".$this->response_code."; msg = ". $this->response_msg, LGD_LOG_FATAL);
    			if ($bRollbackOnError && $this->Check_Auto_Rollback(curl_errno($this->ch))) 
    			{
    				$bRollback = true;
    				$strRollbackReason = "Timeout";
    			}
		    }
		    else
		    {
		        $bTX = false;
		    }
		}
		else 
		{
			$http_res_code = curl_getinfo($this->ch, CURLINFO_HTTP_CODE);
			if ($http_res_code < 200 || $http_res_code >= 300) 
			{
				// http response error
				$bTX = false;
				$this->response_code = "".(30000 + $http_res_code);
				$this->response_msg = "HTTP response code = ".$http_res_code;
				$this->log("TX failed: res code = ".$this->response_code."; msg = ". $this->response_msg, LGD_LOG_FATAL);
				// report
				$bReporting = true;
				$strReportStatus = "HTTP response ".$http_res_code;
				$strReportMsg = $result;
				if ($bRollbackOnError && $http_res_code >= 500) 
				{
					// rollback
					$bRollback = true;
					$strRollbackReason = "HTTP ".$http_res_code;
				}
			}
			else 
			{
				$this->response_json = $result;
				$this->response_array = json_decode($this->response_json, true);
				if (!is_array($this->response_array) || !isset($this->response_array["LGD_RESPCODE"]) || (strlen((string)$this->response_array["LGD_RESPCODE"]) == 0)) 
				{
					// JSON decode failed
					$bTX = false;
					$bReporting = true;
					$strReportStatus = "JSON decode fail";
					$strReportMsg = $result;
					if ($bRollbackOnError) 
					{
						$bRollback = true;
						$strRollbackReason = "JSON decode fail";
					}
					$this->log("JSON Decode failed", LGD_LOG_ERROR);
					$this->response_array = array();
					$this->response_code = LGD_ERR_JSON_DECODE;
					$this->response_msg = "JSON Decode Failed";
				}
				else 
				{
					$this->response_code = $this->response_array["LGD_RESPCODE"];
					$respmsg = isset($this->response_array["LGD_RESPMSG"]) ? $this->response_array["LGD_RESPMSG"] : "";
					$this->response_msg = $this->ConvOutput($respmsg);
					$this->log("Response Code=[".$this->response_code."], Msg=[".$this->response_msg."], Count=".$this->Response_Count(), LGD_LOG_INFO);
					$keys = $this->Response_Names();
					for ($i = 0; $i < $this->Response_Count(); $i++) 
					{
						foreach($keys as $name) 
						{
						    if($this->IsAcceptLog($name,LGD_LOG_DEBUG))
						    {
								$this->log("Response (".$name.", ".$i.") = ".$this->Response($name, $i), LGD_LOG_DEBUG);
							}
						}
					}
				}
			}
		}
		if ($bRollback) 
		{
			// try auto-rollback
			$tx_id = $this->TX_ID;
			$code = $this->response_code;
			$msg = $this->response_msg;
			$this->init();
			$this->Rollback($strRollbackReason);
			// restore previous info
			$this->TX_ID = $tx_id;
			$this->response_code = $code;
			$this->response_msg = $msg;
		}
		if ($bReporting) 
		{
			$this->Report($strReportStatus, $strReportMsg);
		}
		return $bTX;
	}
	function Report_TX()
	{
		$url = $this->config['aux_url'];
		if ($url == "")
		{
			$this->log("Reporting skipped: aux_url is not set in lgdacom.conf", LGD_LOG_WARN);
			return false;
		}
		$result = $this->send_post_data($url, $this->Post, null, $this->config['timeout']);
		if ($result == false) 
		{
			$this->set_curl_error();
			$this->log("Reporting failed: res code = ".$this->response_code."; msg = ". $this->response_msg, LGD_LOG_ERROR);
			return false;
		}
		$http_res_code = curl_getinfo($this->ch, CURLINFO_HTTP_CODE);
		if ($http_res_code < 200 || $http_res_code >= 300) 
		{
			// http response error
			$this->log("Reporting failed: HTTP response code = ".$http_res_code, LGD_LOG_ERROR);
			return false;
		}
		$response_array = json_decode($result, true);
		if (!is_array($response_array)) 
		{
			// JSON decode failed
			$this->log("Report JSON Decode failed", LGD_LOG_ERROR);
			return false;
		}
		$response_code = isset($response_array["LGD_RESPCODE"]) ? $response_array["LGD_RESPCODE"] : "";
		$response_msg = $this->ConvOutput(isset($response_array["LGD_RESPMSG"]) ? $response_array["LGD_RESPMSG"] : "");
		$this->log("Report Response Code=[".$response_code."], Msg=[".$response_msg."]", LGD_LOG_INFO);
		return true;
	}
	function Patch_TX($filename)
	{
		$url = $this->config['aux_url'];
		$tmp_file = tempnam($this->home_dir."/conf", "tmp");
		$fp = fopen($tmp_file, "w");
		$result = $this->post_into_file($url, $this->Post, $fp, null, $this->config['timeout']);
		fclose($fp);
		if ($result == false) 
		{
			unlink($tmp_file);
			$this->log("Patch failed: file = ".$filename, LGD_LOG_ERROR);
			return false;
		}
		else 
		{
			$this->log("Patch success: file = ".$filename, LGD_LOG_INFO);
			$type = curl_getinfo($this->ch, CURLINFO_CONTENT_TYPE);
			if (strncasecmp($type, "text/plain", 10) == 0) 
			{
				$this->log("Patch success: Content-Type = ".$type, LGD_LOG_INFO);
				copy($tmp_file, $this->home_dir."/conf/".$filename);
				unlink($tmp_file);
				return true;			
			}
			else 
			{
				// error
				$fp = fopen($tmp_file, "r");
				$content = fread($fp, 512);
				$this->Report("Patch error : ".$filename, $content);
				fclose($fp);
				unlink($tmp_file);				
			}
			return false;
		}
	}
	function Rollback($reason)
	{
		$RBTX = $this->TX_ID;
		$this->Init_TX($this->MID);
		$this->Set("LGD_TXNAME", "Rollback");
		$this->Set("LGD_RB_TXID", $RBTX);
		$this->Set("LGD_RB_REASON", $reason);
		if ($this->TX(false) == false) return false;
		if ($this->response_code == "0000") return true;
		return false;
	}
	function Report($status, $msg)
	{
		if ($this->config['report_error'] != 1) return false;
		// 오류 보고는 부가 기능이다. 보고 결과가 원래 거래의 응답코드·메시지·거래ID 를 덮어쓰지 않도록 보관했다가 되돌린다.
		$tx_id = $this->TX_ID;
		$code  = $this->response_code;
		$rmsg  = $this->response_msg;
		$this->Init_TX($this->MID);
		$this->Set("LGD_TXNAME", "Report");
		$this->Set("LGD_STATUS", $status);
		$this->Set("LGD_MSG", $msg);
		$result = $this->Report_TX();
		$this->TX_ID = $tx_id;
		$this->response_code = $code;
		$this->response_msg = $rmsg;
		return $result;
	}
	function Patch($filename)
	{
		$this->Init_TX($this->MID);
		$this->Set("LGD_TXNAME", "Patch");
		$this->Set("LGD_FILE", $filename);
		return $this->Patch_TX($filename);
	}
	function Response_Json()
	{
		return ($this->response_json);
	}
	function Response_Count()
	{
		if (!is_array($this->response_array) || empty($this->response_array["LGD_RESPONSE"]) || !is_array($this->response_array["LGD_RESPONSE"])) return 0;
		return count($this->response_array["LGD_RESPONSE"]);
	}
	function Response_Code()
	{
		return ($this->response_code);
	}
	function Response_Msg()
	{
		return ($this->response_msg);
	}
	function Response_Names()
	{
		if ($this->Response_Count() == 0) return null;
		return array_keys($this->response_array["LGD_RESPONSE"][0]);
	}
	function Response($name, $index=0)
	{
		if (!isset($this->response_array["LGD_RESPONSE"][$index][$name])) return "";
		return $this->ConvOutput($this->response_array["LGD_RESPONSE"][$index][$name]);
	}
	/** 응답 문자열을 output_UTF8 설정에 맞게 변환한다. 1 이면 UTF-8 그대로, 0 이면 EUC-KR */
	function ConvOutput($value)
	{
		$value = (string)$value;
		if ($this->config['output_UTF8'] == 1) return $value;
		$converted = @iconv("utf-8", "euc-kr//IGNORE", $value);
		return ($converted === false) ? $value : $converted;
	}
	function Log($msg, $level=LGD_LOG_FATAL)
	{
		if ($level > $this->config["log_level"]) return;
		$err_msg = date("Y-m-d H:i:s")." [".$this->err_label[$level]."] [".$this->TX_ID."] ".$msg."\n";
		error_log($err_msg, 3, $this->log_file);
	}
	function set_credentials($username,$password)
	{
		curl_setopt($this->ch, CURLOPT_USERPWD, "$username:$password");
	}
	function set_referrer($referrer_url)
	{
		curl_setopt($this->ch, CURLOPT_REFERER, $referrer_url);
	}
	function set_user_agent($useragent)
	{
		curl_setopt($this->ch, CURLOPT_USERAGENT, $useragent);
	}
	function include_response_headers($value)
	{
		curl_setopt($this->ch, CURLOPT_HEADER, $value);
	}
	function set_proxy($proxy)
	{
		curl_setopt($this->ch, CURLOPT_PROXY, $proxy);
	}
	function send_post_data($url, $postdata, $ip=null, $timeout=10)
	{
		curl_setopt($this->ch, CURLOPT_URL, $url);
		curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, true);
		if ($ip)
		{
			if($this->debug)
			{
				echo "Binding to ip $ip\n";
			}
			curl_setopt($this->ch, CURLOPT_INTERFACE, $ip);
		}
		curl_setopt($this->ch, CURLOPT_TIMEOUT, $timeout);
		curl_setopt($this->ch, CURLOPT_POST, true);
		$post_array = array();
		if(is_array($postdata))
		{		
			foreach($postdata as $key=>$value)
			{
				$post_array[] = urlencode($key) . "=" . urlencode($value);
				if($this->IsAcceptLog($key,LGD_LOG_DEBUG))
				{
					$this->log("Post [".$key."] = [".$value."]", LGD_LOG_DEBUG);
				}
			}
			$post_string = implode("&",$post_array);
		}
		else 
		{
			$post_string = $postdata;
		}
		curl_setopt($this->ch, CURLOPT_POSTFIELDS, $post_string);
		$result = curl_exec($this->ch);
		if(curl_errno($this->ch))
		{
			if($this->debug)
			{
				echo "Error Occured in Curl\n";
				echo "Error number: " .curl_errno($this->ch) ."\n";
				echo "Error message: " .curl_error($this->ch)."\n";
			}
			return false;
		}
		else
		{
			return $result;
		}
	}
	function fetch_url($url, $ip=null, $timeout=5)
	{
		curl_setopt($this->ch, CURLOPT_URL,$url);
		curl_setopt($this->ch, CURLOPT_HTTPGET,true);
		curl_setopt($this->ch, CURLOPT_RETURNTRANSFER,true);
		if($ip)
		{
			if($this->debug)
			{
				echo "Binding to ip $ip\n";
			}
			curl_setopt($this->ch,CURLOPT_INTERFACE,$ip);
		}
		curl_setopt($this->ch, CURLOPT_TIMEOUT, $timeout);
		$result = curl_exec($this->ch);
		if(curl_errno($this->ch))
		{
			if($this->debug)
			{
				echo "Error Occured in Curl\n";
				echo "Error number: " .curl_errno($this->ch) ."\n";
				echo "Error message: " .curl_error($this->ch)."\n";
			}
			return false;
		}
		else
		{
			return $result;
		}
	}
	function fetch_into_file($url, $fp, $ip=null, $timeout=5)
	{
		curl_setopt($this->ch, CURLOPT_URL, $url);
		curl_setopt($this->ch, CURLOPT_HTTPGET, true);
		curl_setopt($this->ch, CURLOPT_FILE, $fp);
		if($ip)
		{
			if($this->debug)
			{
				echo "Binding to ip $ip\n";
			}
			curl_setopt($this->ch, CURLOPT_INTERFACE, $ip);
		}
		curl_setopt($this->ch, CURLOPT_TIMEOUT, $timeout);
		$result = curl_exec($this->ch);
		if(curl_errno($this->ch))
		{
			if($this->debug)
			{
				echo "Error Occured in Curl\n";
				echo "Error number: " .curl_errno($this->ch) ."\n";
				echo "Error message: " .curl_error($this->ch)."\n";
			}
			return false;
		}
		else
		{
			return true;
		}
	}
	function post_into_file($url, $postdata, $fp, $ip=null, $timeout=10)
	{
		curl_setopt($this->ch, CURLOPT_URL, $url);
		curl_setopt($this->ch, CURLOPT_FILE, $fp);
		if ($ip)
		{
			if($this->debug)
			{
				echo "Binding to ip $ip\n";
			}
			curl_setopt($this->ch, CURLOPT_INTERFACE, $ip);
		}
		curl_setopt($this->ch, CURLOPT_TIMEOUT, $timeout);
		curl_setopt($this->ch, CURLOPT_POST, true);
		$post_array = array();
		if(is_array($postdata))
		{		
			foreach($postdata as $key=>$value)
			{
				$post_array[] = urlencode($key) . "=" . urlencode($value);
				if($this->IsAcceptLog($key,LGD_LOG_DEBUG))
				{
					$this->log("Post [".$key."] = [".$value."]", LGD_LOG_DEBUG);
				}
			}
			$post_string = implode("&",$post_array);
			if($this->debug)
			{
				echo "Url: $url\nPost String: $post_string\n";
			}
		}
		else 
		{
			$post_string = $postdata;
		}
		curl_setopt($this->ch, CURLOPT_POSTFIELDS, $post_string);
		$result = curl_exec($this->ch);
		if(curl_errno($this->ch))
		{
			if($this->debug)
			{
				echo "Error Occured in Curl\n";
				echo "Error number: " .curl_errno($this->ch) ."\n";
				echo "Error message: " .curl_error($this->ch)."\n";
			}
			return false;
		}
		else
		{
			return $result;
		}
	}
	function send_multipart_post_data($url, $postdata, $file_field_array=array(), $ip=null, $timeout=30)
	{
		curl_setopt($this->ch, CURLOPT_URL, $url);
		curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, true);
		if($ip)
		{
			if($this->debug)
			{
				echo "Binding to ip $ip\n";
			}
			curl_setopt($this->ch,CURLOPT_INTERFACE,$ip);
		}
		curl_setopt($this->ch, CURLOPT_TIMEOUT, $timeout);
		curl_setopt($this->ch, CURLOPT_POST, true);
		$headers = array("Expect: ");
		curl_setopt($this->ch, CURLOPT_HTTPHEADER, $headers);
		$result_post = array();
		$post_array = array();
		$post_string_array = array();
		if(!is_array($postdata))
		{
			return false;
		}
		foreach($postdata as $key=>$value)
		{
			$post_array[$key] = $value;
			$post_string_array[] = urlencode($key)."=".urlencode($value);
		}
		$post_string = implode("&",$post_string_array);
		if($this->debug)
		{
			echo "Post String: $post_string\n";
		}
		if(!empty($file_field_array))
		{
			foreach($file_field_array as $var_name => $var_value)
			{
				if(strpos(PHP_OS, "WIN") !== false) $var_value = str_replace("/", "\\", $var_value); // win hack
				// "@파일경로" 업로드는 PHP 7 에서 제거됐다. CURLFile 이 있으면 사용한다. (PHP 5.5+)
				$file_field_array[$var_name] = class_exists('CURLFile') ? new CURLFile($var_value) : "@".$var_value;
			}
		}
		$result_post = array_merge($post_array, $file_field_array);
		curl_setopt($this->ch, CURLOPT_POSTFIELDS, $result_post);
		$result = curl_exec($this->ch);
		if(curl_errno($this->ch))
		{
			if($this->debug)
			{
				echo "Error Occured in Curl\n";
				echo "Error number: " .curl_errno($this->ch) ."\n";
				echo "Error message: " .curl_error($this->ch)."\n";
			}
			return false;
		}
		else
		{
			return $result;
		}
	}
	function store_cookies($cookie_file)
	{
		curl_setopt ($this->ch, CURLOPT_COOKIEJAR, $cookie_file);
		curl_setopt ($this->ch, CURLOPT_COOKIEFILE, $cookie_file);
	}
	function set_cookie($cookie)
	{		
		curl_setopt ($this->ch, CURLOPT_COOKIE, $cookie);
	}
	function get_effective_url()
	{
		return curl_getinfo($this->ch, CURLINFO_EFFECTIVE_URL);
	}
	function get_http_response_code()
	{
		return curl_getinfo($this->ch, CURLINFO_HTTP_CODE);
	}
	function get_error_msg()
	{
		$err = "Error number: " .curl_errno($this->ch) ."\n";
		$err .="Error message: " .curl_error($this->ch)."\n";
		return $err;
	}
	function close()
	{
		// PHP 8 부터 curl_close() 는 아무 동작도 하지 않고, 8.5 부터 deprecated 이다.
		// PHP_VERSION_ID 는 PHP 5.2.7 부터 있으므로 version_compare 를 쓴다.
		if ($this->ch && version_compare(PHP_VERSION, '8.0.0', '<')) curl_close($this->ch);
		$this->ch = null;
	}
		/** mall.conf 의 mertkey. 없으면 빈 문자열 */
	function MertKey($MID)
	{
		return isset($this->config[$MID]) ? (string)$this->config[$MID] : "";
	}
	function GetTimeStamp()
	{
		$Result = "";
		$Result = date("YmdHis");
		return $Result;
	}

	function GetHashData($LGD_MID,$LGD_OID,$LGD_AMOUNT,$LGD_TIMESTAMP)
	{
		$LGD_HASHDATA = "";
		$LGD_HASHDATA = md5($LGD_MID.$LGD_OID.$LGD_AMOUNT.$LGD_TIMESTAMP.$this->MertKey($LGD_MID));
		return $LGD_HASHDATA;
	}

	function GetHashDataOpenpay($LGD_VENDERNO,$LGD_MID,$LGD_OPENPAY_MER_UID,$LGD_OPENPAY_TOKEN,$LGD_TIMESTAMP)
	{
		$LGD_HASHDATA = "";			
		$InputData = "";
		$InputData = $LGD_MID . $LGD_VENDERNO . $LGD_OPENPAY_MER_UID;
		if(empty($LGD_OPENPAY_TOKEN)) $InputData = $InputData . $LGD_TIMESTAMP .$this->MertKey($LGD_MID);
		else $InputData = $InputData . $LGD_OPENPAY_TOKEN . $LGD_TIMESTAMP .$this->MertKey($LGD_MID);
		$LGD_HASHDATA = hash('sha512',$InputData);
		return $LGD_HASHDATA;
	}
	
	function GetHashDataCas($LGD_MID,$LGD_OID,$LGD_AMOUNT,$LGD_RESPCODE,$LGD_TIMESTAMP)
	{
	    $LGD_HASHDATA = "";
	    $LGD_HASHDATA = md5($LGD_MID.$LGD_OID.$LGD_AMOUNT.$LGD_RESPCODE.$LGD_TIMESTAMP.$this->MertKey($LGD_MID));
	    return $LGD_HASHDATA;
	}
		
	/**
	@brief MertKey Bytes 변환
	@param MertKey MertKey
	@date 2014.04.03
	@author SangmanPark (sangman.park@gmail.com)
	@remark MertKey 를 Bytes 로 변환한다.
	*/
	function StringToHex($MertKey)
	{
		$szKey = array();
		$szMertKey = str_split($MertKey,2);
		for ($i = 0 ; $i < 16 ; $i++)
		{
			// hex2bin() 은 PHP 5.4 부터 있다. pack("H*") 는 같은 결과를 내며 PHP 5.2 에서도 동작한다.
			$szKey[$i] = pack("H*", $szMertKey[$i]);
		}
		$szKeyString = implode("", $szKey);

		//for ($i = 0 ; $i < 16 ; $i++)
		//{
		//	echo Bin2Hex($szKeyString[$i])."<BR>";
		//}
		
		return $szKeyString;
	}

	/**
	@brief Micro time 
	@param MertKey MertKey
	@date 2014.04.03
	@author SangmanPark (sangman.park@gmail.com)
	@remark Micro Time 을 구한다.
	*/
	function getMicrotime()
	{
		if (version_compare(PHP_VERSION, '5.0.0', '<'))
		{
			return array_sum(explode(' ', microtime()));
		}

		return microtime(true);
	}

	/**
	@brief Encrypt And Encode
	@param MertKey MertKey
	@param PlainBuffer 원문
	@date 2014.04.03
	@author SangmanPark (sangman.park@gmail.com)
	@remark AES128/ECB/PKCS#5 로 암호화 한후 Base64 Encoding 한다.
	*/
	function EncryptAndEncode($MertKey,$PlainBuffer)
    {
		echo "EncryptAndEncode Start<BR>";	
		$microsecond = $this->getMicrotime();
		$PlainBufferTemp = sprintf("%lf", $microsecond);
		$PlainBufferTemp = substr($PlainBufferTemp,-3);
		$LgdValue = ":LGD:".$PlainBufferTemp;
		$PlainBuffer .= $LgdValue;
		$key = $this->StringToHex($MertKey);
		$EncrytBuffer = $this->Aes128Ecb($key,$PlainBuffer,true);
		$EncryptAndEncodeBuffer = base64_encode($EncrytBuffer); 
		$EncryptReturnValue = $EncryptAndEncodeBuffer;
		echo "EncryptReturnValue = " . $EncryptReturnValue . "<BR>";
		echo "EncryptAndEncode Complete<BR>";
        return $EncryptReturnValue;
	}

	/**
	@brief Decode And Decrypt
	@param MertKey MertKey
	@param EncryptAndEncodeBuffer Encrypt And Encode String
	@date 2014.04.03
	@author SangmanPark (sangman.park@gmail.com)
	@remark Base64 Decoding 한후 AES128/ECB/PKCS#5 로 복호화 한다.
	*/
    function DecodeAndDecrypt($MertKey,$EncryptAndEncodeBuffer)
    {
		echo "DecodeAndDecrypt Start<BR>";
		$key = $this->StringToHex($MertKey);
		$DecodeBuffer = base64_decode($EncryptAndEncodeBuffer);  
		$DecryptBuffer = $this->Aes128Ecb($key,$DecodeBuffer,false);
		$UnPaddString = $this->pkcs5_unpad($DecryptBuffer);
		echo "UnPaddString : ".$UnPaddString . "<BR>";
		echo "DecodeAndDecrypt Complete<BR>";
		$ConvertCharset = iconv("euc-kr", "utf-8", $UnPaddString);	
		return $ConvertCharset;

    }

	/**
	* AES-128/ECB. mcrypt_ecb(MCRYPT_RIJNDAEL_128, ...) 와 같은 결과를 낸다.
	* mcrypt 는 PHP 7.2 에서 제거되어 openssl 을 사용한다. 블록 크기에 맞춰 0x00 으로 채우는 동작도 mcrypt 와 같다.
	*/
	function Aes128Ecb($key, $data, $encrypt)
	{
		// PHP 5.3 은 openssl_encrypt() 는 있으나 OPENSSL_RAW_DATA·OPENSSL_ZERO_PADDING 상수가 없어(5.4 부터) 패딩이 달라진다.
		// 상수가 없으면 mcrypt 를 쓴다.
		if (function_exists('openssl_encrypt') && defined('OPENSSL_RAW_DATA') && defined('OPENSSL_ZERO_PADDING'))
		{
			$options = OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING;
			if ($encrypt)
			{
				$len = strlen($data);
				if ($len % 16 != 0) $data .= str_repeat("\0", 16 - ($len % 16));
				return openssl_encrypt($data, 'AES-128-ECB', $key, $options);
			}
			return openssl_decrypt($data, 'AES-128-ECB', $key, $options);
		}
		return mcrypt_ecb(MCRYPT_RIJNDAEL_128, $key, $data, $encrypt ? MCRYPT_ENCRYPT : MCRYPT_DECRYPT);
	}

	/**
	* PKCS5 패딩추가
	* @param string $text
	* @param int $blocksize
	* @return string
	*/
	function pkcs5_pad($text, $blocksize) 
	{ 
		$pad = $blocksize - (strlen($text) % $blocksize); 
		return $text . str_repeat(chr($pad), $pad); 
	} 
	
	/**
	* PKCS5 패딩제거
	* @param string $text
	* @return boolean|string
	*/
	function pkcs5_unpad($text) 
	{ 
		if (!is_string($text) || $text === "") return false;
		$pad = ord($text[strlen($text)-1]); 
		if ($pad > strlen($text)) return false; 
		if (strspn($text, chr($pad), strlen($text) - $pad) != $pad) return false; 
		return substr($text, 0, -1 * $pad); 
	}
}
