@extends('layouts.app')
@section('content')

@if(session('message'))
<div id="alert" class="alert alert-success">{{session('message')}}</div>
@endif

<?php
if(isset($from) && !empty($from)){
    $rcvfrom = "'".date('Y/m/d',strtotime($from))."'";
}else{
    $rcvfrom ="";
}
if(isset($to) && !empty($to)){
    $rcvto =  "'".date('Y/m/d',strtotime($to))."'";
}else{
    $rcvto ="";
}
if(isset($searchword) && !empty($searchword)){
    $rcvsearchword = $searchword;
}else{
    $rcvsearchword ="";
}
?>

<div class="mx-auto col-12" style="text-align:center;">
    <div><h3>食べすぎやろ</h3></div>
  </div>
  <div class="mx-auto col-12" style="text-align:center;">

  <div class="table-responsive-sm text-nowrap">
      <table class="table table-striped">
          <thead>
              <tr>
                  <th class="text-center">#</th>
                  <th class="text-center">日付</th>
                  <th class="text-center">時間帯</th>
                  <th class="text-center">項目</th>
                  <th class="text-center">熱量</th>
                  <th class="text-center">編集</th>
                  <th class="text-center">削除</th>
              </tr>
          </thead>
          <tbody>
              <?php
              if(isset($results) && !empty($results)){
                foreach($results as $result){
                    echo '<tr>';
                    echo '<td>' . $result->id.'</td>';
                    echo '<td>' . date('Y-m-d',strtotime($result->tgtdate)).'</td>';
                    if($result->tgttimezone==0){
                        echo '<td class="text-center">朝</td>';
                    }else if($result->tgttimezone==1){
                        echo '<td class="text-center">昼</td>';
                    }else if($result->tgttimezone==2){
                        echo '<td class="text-center">夜</td>';
                    }
                    echo '<td class="text-center">'.$result->tgtitem.'</td>';
                    echo '<td class="text-center">'.$result->tgtcalorie.'</td>';
                    echo '<td class="text-center">';
                    echo '<button type="button" class="btn btn-primary" data-toggle="modal" onclick="row_updatedata(this)" data-id="'.$result->id.'"data-target="#dataUpdate" data-tgtdate="'.date('Y-m-d',strtotime($result->tgtdate)).'" data-tgttimezone="'.$result->tgttimezone .'" data-tgtitem="'.$result->tgtitem.'" data-tgtcalorie="'.$result->tgtcalorie.'">';
                    echo '編集';
                    echo '</button>';
                    echo '</td>';
                    echo '<td class="text-center">';
                    echo '<button type="button" class="btn btn-danger" data-toggle="modal" onclick="row_deletedata(this)" data-id="'.$result->id.'"data-target="#dataDelete" data-tgtdate="'.date('Y-m-d',strtotime($result->tgtdate)).'" data-tgttimezone="'.$result->tgttimezone .'" data-tgtitem="'.$result->tgtitem.'" data-tgtcalorie="'.$result->tgtcalorie.'">';
                    echo '削除';
                    echo '</button>';
                    echo '</td>';
                    echo '</tr>';
                }
              }else{
                echo "データなし";
              }

              ?>
          </tbody>
      </table>
    <div class="d-flex justify-content-center mt-5">
        {!! $results->links() !!}
    </div>
</div>
<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
<!-- bootstrap-datepicker -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.ja.min.js"></script>
<script type="text/javascript">
  $(function(){
    setTimeout(function () {
        //保存後に画面がリダイレクトされることを利用している
        $('#alert').fadeOut(3000);
    }, 3000);

    $('#from').val(<?php echo $rcvfrom; ?>);
    $('#to').val(<?php echo $rcvto; ?>);
    $('#searchword').val(<?php echo $rcvsearchword; ?>);
  });
  function row_updatedata(data) {
    let id = data.dataset.id;
    let tgtdate =data.dataset.tgtdate;
    let tgttimezone = data.dataset.tgttimezone;
    let tgtitem = data.dataset.tgtitem;
    let tgtcalorie = data.dataset.tgtcalorie;
    $('#updateId').val(id);
    $('#dataUpdate').on('show.bs.modal', function(e) {
      var modal = $(this);
      modal.find('#tgtdate').val(tgtdate);
      modal.find('#tgttimezone').val(tgttimezone);
      modal.find('#tgtitem').val(tgtitem);
      modal.find('#tgtcalorie').val(tgtcalorie);
    })
  }
  function row_deletedata(data) {
    let id = data.dataset.id;
    let tgtdate =data.dataset.tgtdate;
    let tgttimezone = data.dataset.tgttimezone;
    let tgtitem = data.dataset.tgtitem;
    let tgtcalorie = data.dataset.tgtcalorie;
    $('#deleteId').val(id);
    $('#dataDelete').on('show.bs.modal', function(e) {
      var modal = $(this);
      modal.find('#tgtdate').val(tgtdate);
      modal.find('#tgttimezone').val(tgttimezone);
      modal.find('#tgtitem').val(tgtitem);
      modal.find('#tgtcalorie').val(tgtcalorie);
    })
  }

  $('.datepicker').datepicker({
    // オプションを設定
    language:'ja', // 日本語化
    format: 'yyyy/mm/dd', // 日付表示をyyyy/mm/ddにフォーマット
  });
</script>
</body>
</html>
<!-- 新規作成モーダルダイアログ -->
<div class="modal fade" id="dataCreate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
  <div class="modal-header">
    <h5 class="modal-title" id="exampleModalLabel">新規作成</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <form method="post" action="{{route('calorie.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
      <div class="mb-1">
        <span>日付</span>
        <input type="text" id="tgtdate" name="tgtdate">
      </div>
      <div class="mb-1">
        <span>時間</span>
        <input type="text" id="tgttimezone" name="tgttimezone">
      </div>
      <div class="mb-1">
        <span>項目</span>
        <input type="text" id="tgtitem" name="tgtitem">
      </div>
      <div class="mb-1">
        <span>値段</span>
        <input type="text" id="tgtcalorie" name="tgtcalorie">
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">閉じる</button>
      <button type="submit" class="btn btn-primary">保存</button>
    </div>
</form>
</div>
</div>
</div>
<!-- 編集モーダルダイアログ -->
<div class="modal fade" id="dataUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
  <div class="modal-header">
    <h5 class="modal-title" id="exampleModalLabel">編集</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <form method="post" action="{{route('calorie.update')}}" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="mb-1">
          <span>日付</span>
          <input type="text" id="tgtdate" name="tgtdate">
        </div>
        <div class="mb-1">
          <span>時間</span>
          <input type="text" id="tgttimezone" name="tgttimezone">
        </div>
        <div class="mb-1">
          <span>項目</span>
          <input type="text" id="tgtitem" name="tgtitem">
        </div>
        <div class="mb-1">
          <span>値段</span>
          <input type="text" id="tgtcalorie" name="tgtcalorie">
        </div>
      </div>
      <input type="hidden" name="updateId" id="updateId" value="">
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">閉じる</button>
      <button type="submit" class="btn btn-primary">保存</button>
    </div>
</form>
</div>
</div>
</div>
<!-- 削除モーダルダイアログ -->
<div class="modal fade" id="dataDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
  <div class="modal-header">
    <h5 class="modal-title" id="exampleModalLabel">削除</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <form method="post" action="{{route('calorie.destroy')}}" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="modal-body">
            <div class="mb-1">
              <span>日付</span>
              <input type="text" id="tgtdate" name="tgtdate" disabled="readonly">
            </div>
            <div class="mb-1">
              <span>時間</span>
              <input type="text" id="tgttimezone" name="tgttimezone" disabled="readonly">
            </div>
            <div class="mb-1">
              <span>項目</span>
              <input type="text" id="tgtitem" name="tgtitem" disabled="readonly">
            </div>
            <div class="mb-1">
              <span>値段</span>
              <input type="text" id="tgtcalorie" name="tgtcalorie" disabled="readonly">
            </div>
        </div>
    </div>
    <input type="hidden" name="deleteId" id="deleteId" value="">
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">閉じる</button>
      <button type="submit" class="btn btn-danger">削除</button>
    </div>
</form>
</div>
</div>
</div>
@endsection
