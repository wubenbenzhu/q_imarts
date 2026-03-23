   <?php
   define('IN_ECS', true);
   require_once('includes/init.php');
   header('Content-Type: application/json');
   
   if ($_FILES['upload']) {
       $file = $_FILES['upload'];
       $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
       $filename = uniqid().'.'.$ext;
       $save_path = ROOT_PATH . 'images/upload/' . $filename;
       move_uploaded_file($file['tmp_name'], $save_path);
       echo json_encode(['url' => $ecs->url() . 'images/upload/' . $filename]);
   }
   ?>