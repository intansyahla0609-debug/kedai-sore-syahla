<?php
if($method==='POST'){
  verifyCsrf(); $action=post('action');
  try {
    if($action==='login'){
      $q=$pdo->prepare('SELECT * FROM users WHERE username=? AND aktif=1');$q->execute([post('username')]);$u=$q->fetch();
      if(!$u||!password_verify(post('password'),$u['password_hash']))throw new RuntimeException('Nama pengguna atau kata sandi salah.');
      session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'nama'=>$u['nama'],'username'=>$u['username'],'role'=>$u['role']];go('?');
    }
    needLogin();
    if($action==='logout'){session_destroy();go('?page=login');}
    if($action==='menu_save'){
      needRole(['Owner','Admin']);$id=(int)($_POST['id']??0);$nama=post('nama_menu');$kategori=post('kategori');$harga=(int)($_POST['harga']??0);$stok=(int)($_POST['stok']??-1);
      if($nama===''||!in_array($kategori,['Kopi','Non-Kopi','Makanan'],true)||$harga<1||$stok<0)throw new RuntimeException('Periksa nama, kategori, harga, dan stok menu.');
      if($id){$q=$pdo->prepare('UPDATE menus SET nama_menu=?,kategori=?,harga=?,stok=? WHERE id=?');$q->execute([$nama,$kategori,$harga,$stok,$id]);}else{$q=$pdo->prepare('INSERT INTO menus(nama_menu,kategori,harga,stok) VALUES(?,?,?,?)');$q->execute([$nama,$kategori,$harga,$stok]);}
      flash('Data menu berhasil disimpan.');go('?page=menus');
    }
    if($action==='menu_delete'){
      needRole(['Owner','Admin']);$q=$pdo->prepare('DELETE FROM menus WHERE id=?');$q->execute([(int)$_POST['id']]);flash('Menu dihapus.');go('?page=menus');
    }
    if($action==='transaction'){
      needRole(['Owner','Admin','Kasir']);$customer=post('nama_pelanggan');$ids=$_POST['menu_id']??[];$qtys=$_POST['jumlah']??[];
      if($customer===''||count($ids)<1||count($ids)!==count($qtys))throw new RuntimeException('Isi nama pelanggan dan minimal satu item.');
      $items=[];foreach($ids as $i=>$raw){$mid=(int)$raw;$qty=(int)($qtys[$i]??0);if($mid<1||$qty<1)throw new RuntimeException('Pilih menu dan jumlah minimal 1 untuk setiap baris.');$items[$mid]=($items[$mid]??0)+$qty;}
      $pdo->beginTransaction();$lock=$pdo->prepare('SELECT id,nama_menu,harga,stok FROM menus WHERE id=? FOR UPDATE');$rows=[];$total=0;
      foreach($items as $mid=>$qty){$lock->execute([$mid]);$m=$lock->fetch();if(!$m)throw new RuntimeException('Menu tidak ditemukan.');if((int)$m['stok']<$qty)throw new RuntimeException('Stok '.$m['nama_menu'].' tidak cukup (tersedia '.$m['stok'].'). Transaksi dibatalkan.');$sub=(int)$m['harga']*$qty;$total+=$sub;$rows[]=['menu'=>$m,'qty'=>$qty,'subtotal'=>$sub];}
      $kode='TRX-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));$ins=$pdo->prepare('INSERT INTO transaksi(kode_transaksi,nama_pelanggan,user_id,total_bayar) VALUES(?,?,?,?)');$ins->execute([$kode,$customer,$_SESSION['user']['id'],$total]);$trx=(int)$pdo->lastInsertId();$det=$pdo->prepare('INSERT INTO detail_transaksis(transaksi_id,menu_id,harga_satuan,jumlah,subtotal) VALUES(?,?,?,?,?)');$upd=$pdo->prepare('UPDATE menus SET stok=stok-? WHERE id=?');
      foreach($rows as $r){$det->execute([$trx,$r['menu']['id'],$r['menu']['harga'],$r['qty'],$r['subtotal']]);$upd->execute([$r['qty'],$r['menu']['id']]);}$pdo->commit();go('?page=detail&id='.$trx);
    }
    if($action==='user_save'){
      needRole(['Owner','Admin']);$id=(int)($_POST['id']??0);$name=post('nama');$username=post('username');$role=post('role');$pass=(string)($_POST['password']??'');$allowed=$_SESSION['user']['role']==='Owner'?['Owner','Admin','Kasir']:['Kasir'];
      if($name===''||$username===''||!in_array($role,$allowed,true))throw new RuntimeException('Data pengguna tidak valid atau peran tidak diizinkan.');
      if($id){if($pass!==''){$q=$pdo->prepare('UPDATE users SET nama=?,username=?,role=?,password_hash=? WHERE id=?');$q->execute([$name,$username,$role,password_hash($pass,PASSWORD_DEFAULT),$id]);}else{$q=$pdo->prepare('UPDATE users SET nama=?,username=?,role=? WHERE id=?');$q->execute([$name,$username,$role,$id]);}}
      else{if(strlen($pass)<8)throw new RuntimeException('Kata sandi minimal 8 karakter.');$q=$pdo->prepare('INSERT INTO users(nama,username,role,password_hash) VALUES(?,?,?,?)');$q->execute([$name,$username,$role,password_hash($pass,PASSWORD_DEFAULT)]);}flash('Akun pengguna disimpan.');go('?page=users');
    }
    if($action==='user_toggle'){
      needRole(['Owner','Admin']);$id=(int)$_POST['id'];$q=$pdo->prepare('SELECT role FROM users WHERE id=?');$q->execute([$id]);$target=$q->fetch();if(!$target||$id===$_SESSION['user']['id']||($_SESSION['user']['role']!=='Owner'&&$target['role']!=='Kasir'))throw new RuntimeException('Akun ini tidak dapat dinonaktifkan.');$pdo->prepare('UPDATE users SET aktif=1-aktif WHERE id=?')->execute([$id]);flash('Status akun diperbarui.');go('?page=users');
    }
    throw new RuntimeException('Aksi tidak dikenali.');
  }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();flash($ex instanceof PDOException?'Gagal menyimpan. Pastikan username unik dan data valid.':$ex->getMessage(),'err');go('?page='.e($_GET['page']??'home'));}
}
if($page==='login'&&empty($_SESSION['user'])){renderLogin();exit;}
needLogin();
