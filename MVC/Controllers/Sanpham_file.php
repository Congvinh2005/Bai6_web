    <?php 
    class Sanpham_file extends Controller
    {
        private $sp;

        function __construct(){
            $this -> sp = $this -> model('Sanpham_m');
        }
    function Get_data(){
        $this -> view('Master',[
            'page'=>'UpSanpham_v'
        ]);
    }
   function up_l(){
    if(!isset($_FILES['txtfile']) || $_FILES['txtfile']['error'] != 0){
        echo "<script>alert('Upload file lỗi')</script>";
        return;
    }

    $file = $_FILES['txtfile']['tmp_name'];

    $objReader = PHPExcel_IOFactory::createReaderForFile($file);
    $objExcel  = $objReader->load($file);

    $sheet     = $objExcel->getSheet(0);
    $sheetData = $sheet->toArray(null,true,true,true);

    for($i = 2; $i <= count($sheetData); $i++){

        $masp   = trim((string)$sheetData[$i]['A']);
        $tensp = trim((string)$sheetData[$i]['B']);
        $gia     = trim((string)$sheetData[$i]['C']);
        $soluong  = trim((string)$sheetData[$i]['D']);
        $tgbaohanh    = trim((string)$sheetData[$i]['E']);
        $masx    = trim((string)$sheetData[$i]['F']);

        if($masp == '') continue;
        if(!$this->sp->Sanpham_ins($masp,$tensp,$gia,$soluong,$masx,$tgbaohanh)){
            die(mysqli_error($this->sp->conn));
        }
    }

    echo "<script>alert('Upload sản phẩm thành công!')</script>";
    $this->view('Master',['page'=>'UpSanpham_v']);
}

    }
    ?>