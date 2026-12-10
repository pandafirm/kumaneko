<?php
/*
* PandaFirm-PHP-Module "records.php"
* Version: 2.3.0
* Copyright (c) 2020 PANDASHOKAI LLC
* Distributed under the terms of the GNU Lesser General Public License.
* https://opensource.org/licenses/LGPL-2.1
*/
require_once(dirname(__FILE__)."/lib/base.php");
require_once(dirname(__FILE__)."/lib/driver.php");
class clsRequest extends clsBase
{
	/* valiable */
	private $body;
	private $driver;
	private $response;
	/* constructor */
	public function __construct()
	{
		$this->response=[];
	}
	/* methods */
	protected function GET()
	{
		$this->body=$_GET;
		$this->driver=new clsDriver(dirname(__FILE__)."/storage/json/",isset($this->body["timezone"])?$this->body["timezone"]:date_default_timezone_get());
		if (!isset($this->body["app"])) $this->callrequesterror(400);
		if (isset($this->body["id"]))
		{
			$this->response["record"]=$this->driver->record(
				$this->body["app"],
				$this->body["id"]
			);
			$this->response["total"]=$this->driver->recordcount();
			if (!is_array($this->response["record"])) $this->callrequesterror(500,$this->driver->queryerror());
		}
		if (isset($this->body["query"]))
		{
			$this->response["records"]=$this->driver->records(
				$this->body["app"],
				mb_convert_encoding($raw=$this->body["query"],'UTF8',mb_detect_encoding($raw,'ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN',true)?:'UTF-8'),
				(isset($this->body["sort"]))?$this->body["sort"]:"",
				(isset($this->body["offset"]))?$this->body["offset"]:0,
				(isset($this->body["limit"]))?$this->body["limit"]:0,
				$this->operator
			);
			$this->response["total"]=$this->driver->recordcount();
			if (!is_array($this->response["records"])) $this->callrequesterror(500,$this->driver->queryerror());
		}
		if (!array_key_exists("record",$this->response) && !array_key_exists("records",$this->response)) $this->callrequesterror(400);
		header("HTTP/1.1 200 OK");
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($this->response,JSON_UNESCAPED_UNICODE);
		exit(0);
	}
	protected function POST()
	{
		$this->body=json_decode(mb_convert_encoding($raw=file_get_contents('php://input'),'UTF8',mb_detect_encoding($raw,'ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN',true)?:'UTF-8'),true);
		$this->driver=new clsDriver(dirname(__FILE__)."/storage/json/",isset($this->body["timezone"])?$this->body["timezone"]:date_default_timezone_get());
		if (!isset($this->body["app"])) $this->callrequesterror(400);
		if (!isset($this->body["records"])) $this->callrequesterror(400);
		if ($this->body["app"]=="users") $this->body["records"]=$this->hashpwd($this->body["records"]);
		if ($this->driver->insert($this->body["app"],$this->body["records"],$this->operator))
		{
			$this->response["id"]=$this->driver->insertid();
			$this->response["autonumbers"]=$this->driver->autonumbers();
			if (isset($this->body["notify"])?$this->body["notify"]:false) $this->notify($this->body["app"],$this->driver->record("project","1"));
			header("HTTP/1.1 200 OK");
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode($this->response,JSON_UNESCAPED_UNICODE);
			exit(0);
		}
		else $this->callrequesterror(500,$this->driver->queryerror());
	}
	protected function PUT()
	{
		$this->body=json_decode(mb_convert_encoding($raw=file_get_contents('php://input'),'UTF8',mb_detect_encoding($raw,'ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN',true)?:'UTF-8'),true);
		$this->driver=new clsDriver(dirname(__FILE__)."/storage/json/",isset($this->body["timezone"])?$this->body["timezone"]:date_default_timezone_get());
		if (!isset($this->body["app"])) $this->callrequesterror(400);
		if (!isset($this->body["records"])) $this->callrequesterror(400);
		if ($this->body["app"]=="users") $this->body["records"]=$this->hashpwd($this->body["records"]);
		if ($this->driver->update($this->body["app"],$this->body["records"],$this->operator))
		{
			$this->response["autonumbers"]=$this->driver->autonumbers();
			if (isset($this->body["notify"])?$this->body["notify"]:false) $this->notify($this->body["app"],$this->driver->record("project","1"));
			header("HTTP/1.1 200 OK");
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode($this->response,JSON_UNESCAPED_UNICODE);
			exit(0);
		}
		else $this->callrequesterror(500,$this->driver->queryerror());
	}
	protected function DELETE()
	{
		$this->body=json_decode(mb_convert_encoding($raw=file_get_contents('php://input'),'UTF8',mb_detect_encoding($raw,'ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN',true)?:'UTF-8'),true);
		$this->driver=new clsDriver(dirname(__FILE__)."/storage/json/",isset($this->body["timezone"])?$this->body["timezone"]:date_default_timezone_get());
		if (!isset($this->body["app"])) $this->callrequesterror(400);
		if (isset($this->body["id"]))
		{
			if ($this->driver->delete($this->body["app"],$this->body["id"]))
			{
				if (isset($this->body["notify"])?$this->body["notify"]:false) $this->notify($this->body["app"],$this->driver->record("project","1"));
				header("HTTP/1.1 200 OK");
				header('Content-Type: application/json; charset=utf-8');
				echo json_encode($this->response,JSON_UNESCAPED_UNICODE);
				exit(0);
			}
			else $this->callrequesterror(500,$this->driver->queryerror());
		}
		if (isset($this->body["query"]))
		{
			if ($this->driver->deletes($this->body["app"],mb_convert_encoding($raw=$this->body["query"],'UTF8',mb_detect_encoding($raw,'ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN',true)?:'UTF-8'),$this->operator))
			{
				if (isset($this->body["notify"])?$this->body["notify"]:false) $this->notify($this->body["app"],$this->driver->record("project","1"));
				header("HTTP/1.1 200 OK");
				header('Content-Type: application/json; charset=utf-8');
				echo json_encode($this->response,JSON_UNESCAPED_UNICODE);
				exit(0);
			}
			else $this->callrequesterror(500,$this->driver->queryerror());
		}
		if (isset($this->body["truncate"]))
		{
			if ($this->driver->truncate($this->body["app"]))
			{
				if (isset($this->body["notify"])?$this->body["notify"]:false) $this->notify($this->body["app"],$this->driver->record("project","1"));
				header("HTTP/1.1 200 OK");
				header('Content-Type: application/json; charset=utf-8');
				echo json_encode($this->response,JSON_UNESCAPED_UNICODE);
				exit(0);
			}
			else $this->callrequesterror(500,$this->driver->queryerror());
		}
		$this->callrequesterror(400);
	}
	public function hashpwd($arg_records)
	{
		if (is_array($arg_records))
			foreach ($arg_records as $key=>$value)
				if (isset($value["pwd"]["value"]) && is_string($value["pwd"]["value"]) && $value["pwd"]["value"]!="" && !$this->hashed($value["pwd"]["value"]))
					$arg_records[$key]["pwd"]["value"]=password_hash($value["pwd"]["value"],PASSWORD_DEFAULT);
		return $arg_records;
	}
	public function notify($arg_app,$arg_project)
	{
		if (!is_scalar($arg_app) || !preg_match("/^[0-9A-Za-z_]+\z/u",$arg_app)) return;
		(function($php,$payload){
			$subject=preg_replace(
				"/".basename(dirname(__FILE__))."\/.*$/u",
				'',
				(((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=="off"))?"https://":"http://").$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']
			);
			if (!preg_match('/^https?:\/\/[A-Za-z0-9\-.]+(:[0-9]+)?(\/[A-Za-z0-9\-._~%\/+@,=]*)?\z/u',$subject)) return;
			if (substr(php_uname(),0,7)=="Windows") pclose(popen("start /B {$php} notify_processing.php ".$payload." ".$subject,"r"));
			else exec("nohup {$php} notify_processing.php ".$payload." ".$subject." > /dev/null &");
		})($this->cli($arg_project["cli_path"]["value"]),"{\\\"source\\\":\\\"app\\\",\\\"id\\\":\\\"".$arg_app."\\\"}");
	}
}
$cls_request=new clsRequest();
$cls_request->checkmethod();
?>
