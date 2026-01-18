<?php
    include "../include/session.php";
    include "../include/db_connect.php";

    $num = $_GET["num"];
    $page = $_GET["page"];

    $stmt = $con->prepare("SELECT * FROM board WHERE num = ?");
    $stmt->bind_param('i', $num);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if(!$userid) {
        echo "
            <script>
                alert('게시판 수정은 로그인 후 이용해 주세요!');
                history.go(-1);
            </script>
        ";
        exit;
    }

    $subject = $_POST["subject"];
    $content = $_POST["content"];

    $subject = htmlspecialchars($subject, ENT_QUOTES);
    
    $is_html = $_POST['is_html'] ?? 'n';
    if($is_html !== 'y'){
        $content = htmlspecialchars($content, ENT_QUOTES);
    }

    $regist_day = date("Y-m-d (H:i)");

    // 파일 업로드 디버깅
    echo '<pre>';
    var_dump($_FILES);

    $upload_dir = "./data/";
    echo "upload_dir realpath: " . realpath($upload_dir) . PHP_EOL;

    if (!is_dir($upload_dir)) {
        die("디렉터리 없음");
    }

    if (!is_writable($upload_dir)) {
        die("쓰기 권한 없음");
    }

    if (!move_uploaded_file($_FILES['upfile']['tmp_name'], $upload_dir.'test.jpg')) {
        die("move_uploaded_file 실패");
    }

    echo "업로드 성공";
    exit;

    $upload_dir = './data/';    // 첨부파일 저장 디렉토리
    $blocked_Extensions = ['php', 'jsp', 'asp', 'html']; // 블랙리스트로 차단할 확장자
    $file = $_FILES['upfile'];

    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));   // 소문자로 파일명 변환 후 확장자 추출
    $fileName = basename($file['name']);     // 파일 이름 추출

    $upfile_name = $_FILES["upfile"]["name"];
    $upfile_tmp_name = $_FILES["upfile"]["tmp_name"];
    $upfile_type = $_FILES["upfile"]["type"];
    $upfile_size = $_FILES["upfile"]["size"];
    $upfile_error = $_FILES["upfile"]["error"];

    if($upfile_name && !$upfile_error) {
        if(in_array($fileExtension, $blocked_Extensions)) {     // 확장자 필터링
            echo "
                <script>
                    alert('허용되지 않는 확장자입니다. 파일 업로드를 차단합니다.');
                    history.go(-1);
                </script>
            ";
            exit;
        }
        else if($upfile_size > 10000000) {  // 파일 용량 필터링
            echo "
                <script>
                    alert('업로드 파일 크기가 지정된 용량(10MB)을 초과합니다!<br>파일 크기를 체크해주세요!');
                    history.go(-1);
                </script>
            ";
            exit;
        }
        else {
            // 확장자가 블랙리스트에 없고, 파일 사이즈가 10MB이하면 업로드 진행
            $uploaded_file = $upload_dir.$fileName;
            if(move_uploaded_file($file["tmp_name"], $uploaded_file)) {
                echo "파일이 성공적으로 업로드되었습니다.";
            }
            else {
                echo"
                    <script>
                        alert('파일을 지정한 디렉토리에 복사하는데 실패했습니다.');
                    </script>
                ";
                exit;
            }
        }
    }
    else {
        $upfile_name      = "";
		$upfile_type      = "";
		$copied_file_name = "";
    }

    $stmt = $con->prepare("UPDATE board SET subject = ?, content = ?, is_html = ?, regist_day = ?, file_name = ?, file_type = ?, file_copied = ? WHERE num = ?");
    $stmt->bind_param('sssssssi', $subject, $content, $is_html, $regist_day, $upfile_name, $upfile_type, $copied_file_name, $num);
    $stmt->execute();

    mysqli_close($con);

    // 목록 페이지로 이동
    echo "<script>
            location.href = 'list.php';
        </script>"
?>