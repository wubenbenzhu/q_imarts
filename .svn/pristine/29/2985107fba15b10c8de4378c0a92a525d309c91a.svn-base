<?php

/**
 * Created by JetBrains PhpStorm.
 * User: taoqili
 * Date: 12-7-18
 * Time: 上午11: 32
 * UEditor编辑器通用上传类
 */
class Uploader
{
    private $fileField; //文件域名
    private $file; //文件上传对象
    private $base64; //文件上传对象
    private $config; //配置信息
    private $oriName; //原始文件名
    private $fileName; //新文件名
    private $fullName; //完整文件名,即从当前配置目录开始的URL
    private $filePath; //完整文件名,即从当前配置目录开始的URL
    private $fileSize; //文件大小
    private $fileType; //文件类型
    private $stateInfo; //上传状态信息,
    private $stateMap = array( //上传状态映射表，国际化用户需考虑此处数据的国际化
        "SUCCESS", //上传成功标记，在UEditor中内不可改变，否则flash判断会出错
        "文件大小超出 upload_max_filesize 限制",
        "文件大小超出 MAX_FILE_SIZE 限制",
        "文件未被完整上传",
        "没有文件被上传",
        "上传文件为空",
        "ERROR_TMP_FILE" => "临时文件错误",
        "ERROR_TMP_FILE_NOT_FOUND" => "找不到临时文件",
        "ERROR_SIZE_EXCEED" => "文件大小超出网站限制",
        "ERROR_TYPE_NOT_ALLOWED" => "文件类型不允许",
        "ERROR_CREATE_DIR" => "目录创建失败",
        "ERROR_DIR_NOT_WRITEABLE" => "目录没有写权限",
        "ERROR_FILE_MOVE" => "文件保存时出错",
        "ERROR_FILE_NOT_FOUND" => "找不到上传文件",
        "ERROR_WRITE_CONTENT" => "写入文件内容错误",
        "ERROR_UNKNOWN" => "未知错误",
        "ERROR_DEAD_LINK" => "链接不可用",
        "ERROR_HTTP_LINK" => "链接不是http链接",
        "ERROR_HTTP_CONTENTTYPE" => "链接contentType不正确"
    );

    /**
     * 构造函数
     * @param string $fileField 表单名称
     * @param array $config 配置项
	 * @param string $type	处理文件上传的方式
     */
    public function __construct($fileField, $config, $type = "upload")
    {
        $this->fileField = $fileField;
        $this->config = $config;
        $this->type = $type;
        if ($type == "remote") {
            $this->saveRemote();
        } else if($type == "base64") {
            $this->upBase64();
        } else {
            $this->upFile();
        }

        $this->stateMap['ERROR_TYPE_NOT_ALLOWED'] = mb_convert_encoding($this->stateMap['ERROR_TYPE_NOT_ALLOWED'], 'utf-8', 'auto');
    }

    /**
     * 上传文件的主处理方法
     * @return mixed
     *
    private function upFile()
    {
		
        $file = $this->file = $_FILES[$this->fileField];
		

		 // 创建货号目录
    $goodsDir = 'images/products/' . $goods_no;
    if (!file_exists($goodsDir)) {
        mkdir($goodsDir, 0777, true); // 递归创建
    }
		
        if (!$file) {
            $this->stateInfo = $this->getStateInfo("ERROR_FILE_NOT_FOUND");
            return;
        }
        if ($this->file['error']) {
            $this->stateInfo = $this->getStateInfo($file['error']);
            return;
        } else if (!file_exists($file['tmp_name'])) {
            $this->stateInfo = $this->getStateInfo("ERROR_TMP_FILE_NOT_FOUND");
            return;
        } else if (!is_uploaded_file($file['tmp_name'])) {
            $this->stateInfo = $this->getStateInfo("ERROR_TMPFILE");
            return;
        }

        $this->oriName = $file['name'];
        $this->fileSize = $file['size'];
        $this->fileType = $this->getFileExt();
        $this->fullName = $this->getFullName();
        $this->filePath = $this->getFilePath();
        $this->fileName = $this->getFileName();
        $dirname = dirname($this->filePath);

        //检查文件大小是否超出限制
        if (!$this->checkSize()) {
            $this->stateInfo = $this->getStateInfo("ERROR_SIZE_EXCEED");
            return;
        }

        //检查是否不允许的文件格式
        if (!$this->checkType()) {
            $this->stateInfo = $this->getStateInfo("ERROR_TYPE_NOT_ALLOWED");
            return;
        }

        //创建目录失败
        if (!file_exists($dirname) && !mkdir($dirname, 0777, true)) {
            $this->stateInfo = $this->getStateInfo("ERROR_CREATE_DIR");
            return;
        } else if (!is_writeable($dirname)) {
            $this->stateInfo = $this->getStateInfo("ERROR_DIR_NOT_WRITEABLE");
            return;
        }

        //移动文件
        if (!(move_uploaded_file($file["tmp_name"], $this->filePath) && file_exists($this->filePath))) { //移动失败
            $this->stateInfo = $this->getStateInfo("ERROR_FILE_MOVE");
        } else { // 移动文件
     // 获取原始文件信息
			$originalPath = $this->filePath;
			$originalExt = strtolower($this->getFileExt());
			$fileNameWithoutExt = pathinfo($this->fileName, PATHINFO_FILENAME);
    
			// 生成WebP和JPG版本
			try {
				// 通用转换方法
				$this->webpInfo = $this->generateWebp($originalPath, $originalExt);
				$this->fullName = $this->generateJpg($originalPath, $originalExt);
				
				// 非WebP/JPG格式则删除原始文件
				if (!in_array($originalExt, ['.jpg', '.jpeg', '.webp'])) {
					unlink($originalPath);
				}
			} catch (Exception $e) {
				error_log('格式转换失败: ' . $e->getMessage());
			}
			$this->stateInfo = $this->stateMap[0];
        }
    }*/
	private function upFile()
{
    // 获取上传文件
    $file = $this->file = $_FILES[$this->fileField] ?? null;
    
    
    
    if (!$file) {
        $this->stateInfo = $this->getStateInfo("ERROR_FILE_NOT_FOUND");
        return;
    }
    
    // 检查文件错误
    if ($file['error']) {
        $this->stateInfo = $this->getStateInfo($file['error']);
        return;
    }
    
    // 验证临时文件
    if (!file_exists($file['tmp_name'])) {
        $this->stateInfo = $this->getStateInfo("ERROR_TMP_FILE_NOT_FOUND");
        return;
    }
    
    if (!is_uploaded_file($file['tmp_name'])) {
        $this->stateInfo = $this->getStateInfo("ERROR_TMPFILE");
        return;
    }

    // 获取文件信息
    $this->oriName = $file['name'];
    $this->fileSize = $file['size'];
    $this->fileType = $this->getFileExt();
    
    // ================== 关键修改：区分图片和视频 ==================
    $isVideo = in_array(strtolower($this->fileType), [
        '.flv', '.swf', '.mkv', '.avi', '.rm', '.rmvb', 
        '.mpeg', '.mpg', '.ogg', '.ogv', '.mov', '.wmv', 
        '.mp4', '.webm'
    ]);
    
   
    
    $this->fullName = $this->getFullName();
    $this->filePath = $this->getFilePath();
    $this->fileName = $this->getFileName();
    $dirname = dirname($this->filePath);
    
    // 检查文件大小
    if (!$this->checkSize()) {
        $this->stateInfo = $this->getStateInfo("ERROR_SIZE_EXCEED");
        return;
    }
    
    // 检查文件类型
    if (!$this->checkType()) {
        $this->stateInfo = $this->getStateInfo("ERROR_TYPE_NOT_ALLOWED");
        return;
    }
    
    // 创建目录
    if (!file_exists($dirname) && !mkdir($dirname, 0777, true)) {
        $this->stateInfo = $this->getStateInfo("ERROR_CREATE_DIR");
        return;
    } else if (!is_writeable($dirname)) {
        $this->stateInfo = $this->getStateInfo("ERROR_DIR_NOT_WRITEABLE");
        return;
    }
    
    // 移动文件
    if (!(move_uploaded_file($file["tmp_name"], $this->filePath) && file_exists($this->filePath))) {
        $this->stateInfo = $this->getStateInfo("ERROR_FILE_MOVE");
    } else {
        // ================== 仅对图片文件进行格式转换 ==================
        if (!$isVideo) {
            $originalPath = $this->filePath;
            $originalExt = strtolower($this->getFileExt());
            
            try {
                // 生成WebP和JPG版本（仅限图片）
                $this->webpInfo = $this->generateWebp($originalPath, $originalExt);
                $this->generateJpg($originalPath, $originalExt);
                
                // 删除非JPG/WebP的原始文件
                if (!in_array($originalExt, ['.jpg', '.jpeg', '.webp'])) {
                    unlink($originalPath);
                }
            } catch (Exception $e) {
                error_log('图片格式转换失败: ' . $e->getMessage());
            }
        } else {
            
        }
        
        $this->stateInfo = $this->stateMap[0];
    }
}

    /**
     * 处理base64编码的图片上传
     * @return mixed
     */
    private function upBase64()
    {
        $base64Data = $_POST[$this->fileField];
        $img = base64_decode($base64Data);

        $this->oriName = $this->config['oriName'];
        $this->fileSize = strlen($img);
        $this->fileType = $this->getFileExt();
        $this->fullName = $this->getFullName();
        $this->filePath = $this->getFilePath();
        $this->fileName = $this->getFileName();
        $dirname = dirname($this->filePath);

        //检查文件大小是否超出限制
        if (!$this->checkSize()) {
            $this->stateInfo = $this->getStateInfo("ERROR_SIZE_EXCEED");
            return;
        }

        //创建目录失败
        if (!file_exists($dirname) && !mkdir($dirname, 0777, true)) {
            $this->stateInfo = $this->getStateInfo("ERROR_CREATE_DIR");
            return;
        } else if (!is_writeable($dirname)) {
            $this->stateInfo = $this->getStateInfo("ERROR_DIR_NOT_WRITEABLE");
            return;
        }

        //移动文件
        if (!(file_put_contents($this->filePath, $img) && file_exists($this->filePath))) { //移动失败
            $this->stateInfo = $this->getStateInfo("ERROR_WRITE_CONTENT");
        } else { 
		// 移动文件
     // 获取原始文件信息
    $originalPath = $this->filePath;
    $originalExt = strtolower($this->getFileExt());
    $fileNameWithoutExt = pathinfo($this->fileName, PATHINFO_FILENAME);
    
    // 生成WebP和JPG版本
    try {
        // 通用转换方法
        $this->webpInfo = $this->generateWebp($originalPath, $originalExt);
        $this->fullName = $this->generateJpg($originalPath, $originalExt);
        
        // 非WebP/JPG格式则删除原始文件
        if (!in_array($originalExt, ['.jpg', '.jpeg', '.webp'])) {
            unlink($originalPath);
        }
    } catch (Exception $e) {
        error_log('格式转换失败: ' . $e->getMessage());
    }
            $this->stateInfo = $this->stateMap[0];
        }

    }

    /**
     * 拉取远程图片
     * @return mixed
     */
    private function saveRemote()
    {
        $imgUrl = htmlspecialchars($this->fileField);
        $imgUrl = str_replace("&amp;", "&", $imgUrl);
	    
        //获取带有GET参数的真实图片url路径
        $pathRes     = parse_url($imgUrl);
        $queryString = isset($pathRes['query']) ? $pathRes['query'] : '';
        $imgUrl      = str_replace('?' . $queryString, '', $imgUrl);

        //http开头验证
        if (strpos($imgUrl, "http") !== 0) {
            $this->stateInfo = $this->getStateInfo("ERROR_HTTP_LINK");
            return;
        }
        //获取请求头并检测死链
        $heads = get_headers($imgUrl, 1);
        if (!(stristr($heads[0], "200") && stristr($heads[0], "OK"))) {
            $this->stateInfo = $this->getStateInfo("ERROR_DEAD_LINK");
            return;
        }
        //格式验证(扩展名验证和Content-Type验证)
        $fileType = strtolower(strrchr($imgUrl, '.'));
        if (!in_array($fileType, $this->config['allowFiles']) || !isset($heads['Content-Type']) || !stristr($heads['Content-Type'], "image")) {
            $this->stateInfo = $this->getStateInfo("ERROR_HTTP_CONTENTTYPE");
            return;
        }

        //打开输出缓冲区并获取远程图片
        ob_start();
        $context = stream_context_create(
            array('http' => array(
                'follow_location' => false // don't follow redirects
            ))
        );
        readfile($imgUrl . '?' . $queryString, false, $context);
        $img = ob_get_contents();
        ob_end_clean();
        preg_match("/[\/]([^\/]*)[\.]?[^\.\/]*$/", $imgUrl, $m);

        $this->oriName = $m ? $m[1]:"";
        $this->fileSize = strlen($img);
        $this->fileType = $this->getFileExt();
        $this->fullName = $this->getFullName();
        $this->filePath = $this->getFilePath();
        $this->fileName = $this->getFileName();
        $dirname = dirname($this->filePath);

        //检查文件大小是否超出限制
        if (!$this->checkSize()) {
            $this->stateInfo = $this->getStateInfo("ERROR_SIZE_EXCEED");
            return;
        }

        //检查文件内容是否真的是图片
        if (substr(mime_content_type($this->filePath), 0, 5) != 'image') {
            $this->stateInfo = $this->getStateInfo("ERROR_TYPE_NOT_ALLOWED");
            return;
        }

        //创建目录失败
        if (!file_exists($dirname) && !mkdir($dirname, 0777, true)) {
            $this->stateInfo = $this->getStateInfo("ERROR_CREATE_DIR");
            return;
        } else if (!is_writeable($dirname)) {
            $this->stateInfo = $this->getStateInfo("ERROR_DIR_NOT_WRITEABLE");
            return;
        }

        //移动文件
        if (!(file_put_contents($this->filePath, $img) && file_exists($this->filePath))) { //移动失败
            $this->stateInfo = $this->getStateInfo("ERROR_WRITE_CONTENT");
        } else { 
		// 移动文件
     // 获取原始文件信息
    $originalPath = $this->filePath;
    $originalExt = strtolower($this->getFileExt());
    $fileNameWithoutExt = pathinfo($this->fileName, PATHINFO_FILENAME);
    
    // 生成WebP和JPG版本
    try {
        // 通用转换方法
       $this->webpInfo = $this->generateWebp($originalPath, $originalExt);
      $this->fullName =   $this->generateJpg($originalPath, $originalExt);
        
        // 非WebP/JPG格式则删除原始文件
        if (!in_array($originalExt, ['.jpg', '.jpeg', '.webp'])) {
            unlink($originalPath);
        }
    } catch (Exception $e) {
        error_log('格式转换失败: ' . $e->getMessage());
    }
            $this->stateInfo = $this->stateMap[0];
        }

    }

    /**
     * 上传错误检查
     * @param $errCode
     * @return string
     */
    private function getStateInfo($errCode)
    {
        return !$this->stateMap[$errCode] ? $this->stateMap["ERROR_UNKNOWN"] : $this->stateMap[$errCode];
    }

    /**
     * 获取文件扩展名
     * @return string
     */
    private function getFileExt()
    {
        return strtolower(strrchr($this->oriName, '.'));
    }

    /**
     * 重命名文件
     * @return string
     */
    private function getFullName()
    {
		
		$goods_no = isset($_GET['goods_no']) ? $_GET['goods_no'] : 'default';
		// 过滤非法字符
		$goods_no = preg_replace('/[^\w]/', '', $goods_no);
        //替换日期事件
        $t = time();
        $d = explode('-', date("Y-y-m-d-H-i-s"));
        $format = $this->config["pathFormat"];
		 // 替换路径中的 {goods_no}
		$format = str_replace("{goods_no}", $goods_no, $format);
        $format = str_replace("{yyyy}", $d[0], $format);
        $format = str_replace("{yy}", $d[1], $format);
        $format = str_replace("{mm}", $d[2], $format);
        $format = str_replace("{dd}", $d[3], $format);
        $format = str_replace("{hh}", $d[4], $format);
        $format = str_replace("{ii}", $d[5], $format);
        $format = str_replace("{ss}", $d[6], $format);
        $format = str_replace("{time}", $t, $format);

        //过滤文件名的非法字符,并替换文件名
        $oriName = substr($this->oriName, 0, strrpos($this->oriName, '.'));
        $oriName = preg_replace("/[\|\?\"\<\>\/\*\\\\]+/", '', $oriName);
        $format = str_replace("{filename}", $oriName, $format);

        //替换随机字符串
        $randNum = rand(1, 10000000000) . rand(1, 10000000000);
        if (preg_match("/\{rand\:([\d]*)\}/i", $format, $matches)) {
            $format = preg_replace("/\{rand\:[\d]*\}/i", substr($randNum, 0, $matches[1]), $format);
        }

        if($this->fileType){
            $ext = $this->fileType;
        } else {
            $ext = $this->getFileExt();
        }
        return $format . $ext;
    }

    /**
     * 获取文件名
     * @return string
     */
    private function getFileName () {
        return substr($this->filePath, strrpos($this->filePath, '/') + 1);
    }

    /**
     * 获取文件完整路径
     * @return string
     */
    private function getFilePath()
    {
        $fullname = $this->fullName;
        $rootPath = $_SERVER['DOCUMENT_ROOT'];

        if (substr($fullname, 0, 1) != '/') {
            $fullname = '/' . $fullname;
        }

        return $rootPath . $fullname;
    }

    /**
     * 文件类型检测
     * @return bool
     */
    private function checkType()
    {
        return in_array($this->getFileExt(), $this->config["allowFiles"]);
    }

    /**
     * 文件大小检测
     * @return bool
     */
    private function  checkSize()
    {
        return $this->fileSize <= ($this->config["maxSize"]);
    }
// WebP生成方法（返回生成的WebP相对路径）
private function generateWebp($sourcePath, $sourceExt) {
    $webpPath = preg_replace('/\.[^.]+$/', '.webp', $sourcePath);
    $image = $this->createImageResource($sourcePath, $sourceExt);
    
    if ($image) {
        // 创建目录（如果不存在）
        $dir = dirname($webpPath);
        if (!is_dir($dir) && !mkdir($dir, 0777, true)) {
            return false; // 目录创建失败
        }
        
        // 保存WebP
        if (imagewebp($image, $webpPath, 80)) {
            imagedestroy($image);
            // 转换为相对路径并返回
            return $this->getRelativePath($webpPath);
        }
        imagedestroy($image);
    }
    return false;
}

// JPG生成方法（返回生成的JPG相对路径）
private function generateJpg($sourcePath, $sourceExt) {
    $jpgPath = preg_replace('/\.[^.]+$/', '.jpg', $sourcePath);
    $image = $this->createImageResource($sourcePath, $sourceExt);
    
    if ($image) {
        // 处理透明背景（PNG/GIF转JPG）
        if (in_array($sourceExt, ['.png', '.gif'])) {
            $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
            imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
            imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
            $image = $bg;
        }
        
        // 保存JPG
        if (imagejpeg($image, $jpgPath, 90)) {
            imagedestroy($image);
            // 转换为相对路径并返回
            return $this->getRelativePath($jpgPath);
        }
        imagedestroy($image);
    }
    return false;
}

// 将绝对路径转换为相对路径
private function getRelativePath($absolutePath) {
    // 定义项目根目录（根据实际项目结构调整）
    $basePath = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/';
    
    // 统一路径分隔符
    $basePath = str_replace('\\', '/', $basePath);
    $absolutePath = str_replace('\\', '/', $absolutePath);
    
    // 移除基础路径部分
    if (strpos($absolutePath, $basePath) === 0) {
        $relative = substr($absolutePath, strlen($basePath));
        // 确保路径开头有斜杠
        return '/' . ltrim($relative, '/');
    }
    
    // 如果无法转换，返回原始路径的最后两级（确保路径格式正确）
    $parts = explode('/', $absolutePath);
    $count = count($parts);
    
    if ($count >= 2) {
        // 返回最后两部分时添加斜杠
        return '/' . $parts[$count-2] . '/' . $parts[$count-1];
    } elseif ($count == 1) {
        return '/' . $parts[0];
    }
    return '';
}

// 支持多格式的GD资源创建
private function createImageResource($path, $ext) {
    switch ($ext) {
        case '.jpg': case '.jpeg': return imagecreatefromjpeg($path);
        case '.png': return imagecreatefrompng($path);
        case '.gif': return imagecreatefromgif($path);
        case '.webp': return imagecreatefromwebp($path);
        case '.bmp': return imagecreatefrombmp($path);
        default: return null;
    }
}
    /**
     * 获取当前上传成功文件的各项信息
     * @return array
     */
    public function getFileInfo() {
		
   return array(
        "state" => $this->stateInfo,
        "url" => $this->fullName,          // 原始 JPG/PNG 路径
        "webp_url" =>$this->webpInfo, // WebP 路径
        "title" => $this->fileName,
        "original" => $this->oriName,
        "type" => $this->fileType,
        "size" => $this->fileSize
    );
}

}
