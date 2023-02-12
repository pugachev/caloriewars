@extends('layouts.app')
@section('content')

@if(session('message'))
<div class="alert alert-success">{{session('message')}}</div>
@endif

<div class="mx-auto col-12" style="text-align:center;">
    <div><h3>Amazonに金遣いすぎやろ</h3></div>
  </div>
  <div class="mx-auto col-12" style="text-align:center;">

  <div class="table-responsive-sm text-nowrap">
      <table class="table table-striped">
          <thead>
              <tr>
                  <th class="text-center">#</th>
                  <th class="text-center">日付</th>
                  <th class="text-center">項目</th>
                  <th class="text-center">値段</th>
                  <th class="text-center">編集</th>
                  <th class="text-center">削除</th>
              </tr>
          </thead>
          <tbody>
              <?php
                foreach($results as $result){
                    echo '<tr>';
                    echo '<td>' . $result['id'] . '</td>';
                    echo '<td>' . date('Y-m-d',strtotime($result['tgtdate'])).'</td>';
                    echo '<td>' . $result['exitem'].'</td>';
                    echo '<td class="text-right">'.$result['tgttimezone'].'</td>';
                    echo '<td class="text-right">'.$result['tgtitem'].'</td>';
                    echo '<td class="text-right">'.$result['tgtcalorie'].'</td>';
                    echo '<td class="text-center">';
                    echo '<button type="button" class="btn btn-primary" data-toggle="modal" onclick="row_updatedata(this)" data-id="'.$result['id'].'"data-target="#dataUpdate" data-exdate="'.date('Y-m-d',strtotime($result['exdate'])).'" data-exitem="'.$result['exitem'] .'" data-exprice="'.$result['exprice'].'">';
                    echo '編集';
                    echo '</button>';
                    echo '</td>';
                    echo '<td class="text-center">';
                    echo '<button type="button" class="btn btn-danger" data-toggle="modal" onclick="row_deletedata(this)" data-id="'.$result['id'].'"data-target="#dataDelete" data-exdate="'.date('Y-m-d',strtotime($result['exdate'])).'" data-exitem="'.$result['exitem'] .'" data-exprice="'.$result['exprice'].'">';
                    echo '削除';
                    echo '</button>';
                    echo '</td>';
                    echo '</tr>';
                }
              ?>
          </tbody>
      </table>
</div>
<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
<!-- bootstrap-datepicker -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.ja.min.js"></script>
<script type="text/javascript">
  $(function(){

  });
  function row_updatedata(data) {
    let id = data.dataset.id;
    let exdate =data.dataset.exdate;
    let exitem = data.dataset.exitem;
    let exprice = data.dataset.exprice;
    $('#dataUpdate').on('show.bs.modal', function(e) {
      var modal = $(this);
      modal.find('#exdate').val(exdate);
      modal.find('#exitem').val(exitem);
      modal.find('#exprice').val(exprice);
      modal.find('#hiddenid').val(id);
    })
  }
  function row_deletedata(data) {
    let id = data.dataset.id;
    let exdate =data.dataset.exdate;
    let exitem = data.dataset.exitem;
    let exprice = data.dataset.exprice;
    $('#dataDelete').on('show.bs.modal', function(e) {
      var modal = $(this);
      modal.find('#exdate').val(exdate);
      modal.find('#exitem').val(exitem);
      modal.find('#exprice').val(exprice);
      modal.find('#hiddenid').val(id);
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
  <form action="index.php" method="post">
    <div class="modal-body">
      <div class="mb-1">
        <span>日付</span>
        <input type="text" id="exdate" name="exdate">
      </div>
      <div class="mb-1">
        <span>項目</span>
        <input type="text" id="exitem" name="exitem">
      </div>
      <div class="mb-1">
        <span>値段</span>
        <input type="text" id="exprice" name="exprice">
      </div>
    </div>
    <input type="hidden" name="hCreate" value="hCreate">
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
  <form action="index.php" method="post">
    <div class="modal-body">
      <div class="mb-1">
        <span>日付</span>
        <input type="text" id="exdate" name="exdate" value="">
      </div>
      <div class="mb-1">
        <span>項目</span>
        <input type="text" id="exitem" name="exitem" value="">
      </div>
      <div class="mb-1">
        <span>値段</span>
        <input type="text" id="exprice" name="exprice" value="">
      </div>
      <input type="hidden" name="hiddenid" id="hiddenid" value="">
    </div>
    <input type="hidden" name="hUpdate" value="hUpdate">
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
  <form action="index.php" method="post">
    <div class="modal-body">
      <div class="mb-1">
        <span>日付</span>
        <input type="text" id="exdate" name="exdate" value="" disabled="disabled">
      </div>
      <div class="mb-1">
        <span>項目</span>
        <input type="text" id="exitem" name="exitem" value="" disabled="disabled">
      </div>
      <div class="mb-1">
        <span>値段</span>
        <input type="text" id="exprice" name="exprice" value="" disabled="disabled">
      </div>
      <input type="hidden" name="hiddenid" id="hiddenid" value="">
    </div>
    <input type="hidden" name="hDelete" value="hDelete">
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-dismiss="modal">閉じる</button>
      <button type="submit" class="btn btn-danger">削除</button>
    </div>
</form>
</div>
</div>
</div>
@endsection
