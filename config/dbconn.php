<?php
include 'db_constant.php';
date_default_timezone_set('Asia/Kolkata');
define('DATE_FORMAT', 'd M Y');
define('DATE_TIME_FORMAT', 'd M Y, h:i:s A');
class DBConn
{
	public $conn;
	function __construct($type)
	{
		if($type == "web")
		$this->conn = new mysqli(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE);
		if ($this->conn->connect_error) {
            echo "failed";
		    die("Connection failed: " . $this->conn->connect_error);
		}
	mysqli_query($this->conn,"SET character_set_results='utf8'");
	mb_language('uni');
	mb_internal_encoding('UTF-8');
	mysqli_query($this->conn,"set names 'utf8'");
	}
	function __destruct()
	{
		if($this->conn)
		$this->conn->close();
	}
	function insertSet($table, $string)
	{
       $sql = "INSERT INTO ".$table." SET ".$string;
		// echo $sql;
		if ($this->conn->query($sql) === TRUE)
		return $this->conn->insert_id;
		else
		return false;
	}
	function updateTable($table, $string, $cond="")
	{
	 $sql = "UPDATE ".$table." SET ".$string;
		if($cond <> "")
		$sql .= " WHERE ".$cond;

		// echo $sql;
		if ($this->conn->query($sql) === TRUE)
		return true;
		else
		return false;
	}
	function countRows($table, $cond="")
	{
		$sql = "SELECT * FROM ".$table;
		if($cond <> "")
		$sql .= " WHERE ".$cond;
		// echo $sql;
		$res = $this->conn->query($sql);

		return $res->num_rows;
	}

	function fetch($table, $cond="", $order="", $ord_type="", $limit="")
	{
		$sql = "SELECT * FROM ".$table;
		if($cond <> "")
		$sql .= " WHERE ".$cond;
		if($order <> "")
		$sql .= " ORDER BY ".$order." ".$ord_type;
		if($limit <> "")
		$sql .= " LIMIT ".$limit;
		 //echo $sql;
		$res = $this->conn->query($sql);

		if($res->num_rows > 0)
		{
			unset($resarr);
			while($arr = $res->fetch_assoc())
			$resarr[] = $arr;

			return $resarr;
		}
		else
		return false;
	}
	//Fetch rand
		function fetchRand($table, $cond="", $order="", $ord_type="RAND()", $limit="")
	{
		$sql = "SELECT * FROM ".$table;
		if($cond <> "")
		$sql .= " WHERE ".$cond;
		if($order <> "")
		$sql .= " ORDER BY ".$ord_type;
		if($limit <> "")
		$sql .= " LIMIT ".$limit;
		//echo $sql;
		$res = $this->conn->query($sql);

		if($res->num_rows > 0)
		{
			unset($resarr);
			while($arr = $res->fetch_assoc())
			$resarr[] = $arr;

			return $resarr;
		}
		else
		return false;
	}
	//pagination
		function pagination($table, $cond="", $order="", $ord_type="ASC", $start_from="", $limit="")
	{
		$sql = "SELECT * FROM ".$table;
		if($cond <> "")
		$sql .= " WHERE ".$cond;
		if($order <> "")
		$sql .= " ORDER BY ".$order." ".$ord_type;
		if($start_from <> "")
		$sql .= " LIMIT ".$start_from.", ".$limit;
		//echo $sql;

		$res = $this->conn->query($sql);

		if($res->num_rows > 0)
		{
			unset($resarr);

			while($arr = $res->fetch_assoc())
			$resarr[] = $arr;

			return $resarr;
		}
		else
		return false;
	}
//.end pagination

		function fetchLike($table, $colmn,$like, $order="", $ord_type="DESC", $limit="")
	{
		$sql = "SELECT * FROM ".$table;
		if($colmn <> "")
		$sql .= " WHERE ".$colmn." LIKE '".$like."%'";
		if($order <> "")
		$sql .= " ORDER BY ".$order." ".$ord_type;
		if($limit <> "")
		$sql .= " LIMIT ".$limit;
		//echo $sql;
	   $res = $this->conn->query($sql);

		if($res->num_rows > 0)
		{
			unset($resarr);
			while($arr = $res->fetch_assoc())
			$resarr[] = $arr;

			return $resarr;
		}
		else
		return false;
	}
	function fetchDesc($table, $cond="", $order="", $ord_type="DESC", $limit="")
	{
		$sql = "SELECT * FROM ".$table;
		if($cond <> "")
		$sql .= " WHERE ".$cond;
		if($order <> "")
		$sql .= " ORDER BY ".$order." ".$ord_type;
		if($limit <> "")
		$sql .= " LIMIT ".$limit;
		//echo $sql;
	   $res = $this->conn->query($sql);

		if($res->num_rows > 0)
		{
			unset($resarr);
			while($arr = $res->fetch_assoc())
			$resarr[] = $arr;

			return $resarr;
		}
		else
		return false;
	}

	function fetchSingle($table, $cond="", $order="", $ord_type="ASC")
	{
		$sql = "SELECT * FROM ".$table;
		if($cond <> "")
		$sql .= " WHERE ".$cond;
		if($order <> "")
		$sql .= " ORDER BY ".$order." ".$ord_type;

		$sql .= " LIMIT 0,1";
		// echo $sql;
		$res = $this->conn->query($sql);

		if($res->num_rows > 0)
		return $res->fetch_assoc();

		else
		return false;
	}
	function fetchSingleDesc($table, $cond="", $order="", $ord_type="")
	{
		$sql = "SELECT * FROM ".$table;
		if($cond <> "")
		$sql .= " WHERE ".$cond;
		if($order <> "")
		$sql .= " ORDER BY ".$order." ".$ord_type;

		$sql .= " LIMIT 0,1";
		//echo $sql;
		$res = $this->conn->query($sql);

		if($res->num_rows > 0)
		return $res->fetch_assoc();

		else
		return false;
	}
	function deleteRecord($table, $cond="")
	{
		$sql = "DELETE FROM ".$table;
		if($cond <> "")
		$sql .= " WHERE ".$cond;
		// echo $sql;
		if ($this->conn->query($sql) === TRUE)
		return true;
		else
		return false;
	}
		function getLastid($table)
	{
        $sql = "SELECT * FROM ".$table;
        $sql .= " ORDER BY `id` DESC";
        $sql .= " LIMIT 0,1";
        $res = $this->conn->query($sql);
		// echo $sql;
		if($res->num_rows > 0)
		return $res->fetch_assoc();

		else
		return false;

	}
	function getLast($table, $cond="")
	{
        $sql = "SELECT * FROM ".$table;
        if($cond <> "")
		$sql .= " WHERE ".$cond;
        $sql .= " ORDER BY `id` DESC";
        $sql .= " LIMIT 0,1";
        $res = $this->conn->query($sql);

		if($res->num_rows > 0)
		return $res->fetch_assoc();

		else
		return false;

	}

	function executeQuery($sql)
	{
		return $this->conn->query($sql);
	}
	function getElement($table, $col, $cond="")
	{
		$sql = "SELECT ".$col." FROM ".$table;
		if($cond != "")
		$sql .= " WHERE ".$cond;
		//echo $sql;
		$val = $this->conn->query($sql)->fetch_assoc();
		return $val[$col];
	}
	//crop image

        function ImageResize($width, $height, $img_name)
        {
                list($w, $h) = getimagesize($_FILES['userImage']['tmp_name']);
                $ratio = max($width/$w, $height/$h);
                $h = ceil($height / $ratio);
                $x = ($w - $width / $ratio) / 2;
                $w = ceil($width / $ratio);
                $path = $img_name;
                if($_FILES['userImage']['type']=='image/jpeg')
                {
                    $imgString = file_get_contents($_FILES['userImage']['tmp_name']);
                    $image = imagecreatefromstring($imgString);
                    $tmp = imagecreatetruecolor($width, $height);
                    imagecopyresampled($tmp, $image, 0, 0, $x, 0, $width, $height, $w, $h);
                    imagejpeg($tmp, $path, 100);
                }
                else if($_FILES['userImage']['type']=='image/png')
                {
                    $image = imagecreatefrompng($_FILES['userImage']['tmp_name']);
                    $tmp = imagecreatetruecolor($width,$height);
                    imagealphablending($tmp, false);
                    imagesavealpha($tmp, true);
                    imagecopyresampled($tmp, $image,0,0,$x,0,$width,$height,$w, $h);
                    imagepng($tmp, $path, 0);
                }
                else if($_FILES['userImage']['type']=='image/gif')
                {
                    $image = imagecreatefromgif($_FILES['userImage']['tmp_name']);

                    $tmp = imagecreatetruecolor($width,$height);
                    $transparent = imagecolorallocatealpha($tmp, 0, 0, 0, 127);
                    imagefill($tmp, 0, 0, $transparent);
                    imagealphablending($tmp, true);

                    imagecopyresampled($tmp, $image,0,0,0,0,$width,$height,$w, $h);
                    imagegif($tmp, $path);
                }
                else
                {
                    return false;
                }

                return true;
                imagedestroy($image);
                imagedestroy($tmp);
        }
        function GetMarks($table,$col1,$col2, $cond=""){
        	$sql = "SELECT  SUM(".$col1.")as tm, SUM(".$col2.")as om FROM ".$table;
        	if($cond <> "")
        	$sql .= " WHERE ".$cond;
        	$sql .= " ORDER BY `id` DESC";
        	$sql .= " LIMIT 0,1";
        	$res = $this->conn->query($sql);
        	if($res->num_rows > 0)
        		return $res->fetch_assoc();
        		else
        		return false;
        		}

		//news image
	function ImageResizer($width, $height, $img_name)
			{

					list($w, $h) = getimagesize($_FILES['file']['tmp_name']);
					$ratio = max($width/$w, $height/$h);
					$h = ceil($height / $ratio);
					$x = ($w - $width / $ratio) / 2;
					$w = ceil($width / $ratio);
					$path = $img_name;
					if($_FILES['file']['type']=='image/jpeg')
					{
						$imgString = file_get_contents($_FILES['file']['tmp_name']);
						$image = imagecreatefromstring($imgString);
						$tmp = imagecreatetruecolor($width, $height);
						imagecopyresampled($tmp, $image, 0, 0, $x, 0, $width, $height, $w, $h);
						imagejpeg($tmp, $path, 100);
					}
					else if($_FILES['file']['type']=='image/png')
					{
						$image = imagecreatefrompng($_FILES['file']['tmp_name']);
						$tmp = imagecreatetruecolor($width,$height);
						imagealphablending($tmp, false);
						imagesavealpha($tmp, true);
						imagecopyresampled($tmp, $image,0,0,$x,0,$width,$height,$w, $h);
						imagepng($tmp, $path, 0);
					}
					else if($_FILES['file']['type']=='image/gif')
					{
						$image = imagecreatefromgif($_FILES['file']['tmp_name']);

						$tmp = imagecreatetruecolor($width,$height);
						$transparent = imagecolorallocatealpha($tmp, 0, 0, 0, 127);
						imagefill($tmp, 0, 0, $transparent);
						imagealphablending($tmp, true);

						imagecopyresampled($tmp, $image,0,0,0,0,$width,$height,$w, $h);
						imagegif($tmp, $path);
					}
					else
					{
						return false;
					}

					return true;
					imagedestroy($image);
					imagedestroy($tmp);
			}
//header image resize
function headerResize($width, $height, $img_name)
			{

					list($w, $h) = getimagesize($_FILES['file']['tmp_name']);
					$ratio = max($width/$w, $height/$h);
					$h = ceil($height / $ratio);
					$x = ($w - $width / $ratio) / 2;
					$w = ceil($width / $ratio);
					$path = $img_name;
					if($_FILES['file']['type']=='image/jpeg')
					{
						$imgString = file_get_contents($_FILES['file']['tmp_name']);
						$image = imagecreatefromstring($imgString);
						$tmp = imagecreatetruecolor($width, $height);
						imagecopyresampled($tmp, $image, 0, 0, $x, 0, $width, $height, $w, $h);
						imagejpeg($tmp, $path, 100);
					}
					else if($_FILES['file']['type']=='image/png')
					{
						$image = imagecreatefrompng($_FILES['file']['tmp_name']);
						$tmp = imagecreatetruecolor($width,$height);
						imagealphablending($tmp, false);
						imagesavealpha($tmp, true);
						imagecopyresampled($tmp, $image,0,0,$x,0,$width,$height,$w, $h);
						imagepng($tmp, $path, 0);
					}
					else if($_FILES['file']['type']=='image/gif')
					{
						$image = imagecreatefromgif($_FILES['file']['tmp_name']);

						$tmp = imagecreatetruecolor($width,$height);
						$transparent = imagecolorallocatealpha($tmp, 0, 0, 0, 127);
						imagefill($tmp, 0, 0, $transparent);
						imagealphablending($tmp, true);

						imagecopyresampled($tmp, $image,0,0,0,0,$width,$height,$w, $h);
						imagegif($tmp, $path);
					}
					else
					{
						return false;
					}

					return true;
					imagedestroy($image);
					imagedestroy($tmp);
			}
                function fetchCouponHistory($table) {
                $cond = "`last_use_date` IS NOT NULL AND `last_use_date` < NOW() - INTERVAL 30 DAY";

                $sql = "SELECT * FROM " . $table;
                if ($cond != "")
                 $sql .= " WHERE " . $cond;

                $res = $this->conn->query($sql);

                if ($res->num_rows > 0) {
                unset($resarr);
                while ($arr = $res->fetch_assoc())
                $resarr[] = $arr;

                return $resarr;
                } else {
                return false;
                }
                }
// Soft delete function (status = 0 instead of DELETE)
function softDelete($table, $cond = "")
{
    if ($cond == "") {
        return false;
    }

    $sql = "UPDATE " . $table . " SET status = 0 WHERE " . $cond;

    if ($this->conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}


}
?>
