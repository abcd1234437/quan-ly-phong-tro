<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Họ và tên</label><input class="form-control" name="full_name" value="<?=e((string)old('full_name',$tenant['full_name']??''))?>" required></div>
    <div class="col-md-3"><label class="form-label">Số điện thoại</label><input class="form-control" name="phone" value="<?=e((string)old('phone',$tenant['phone']??''))?>" required></div>
    <div class="col-md-3"><label class="form-label">CCCD</label><input class="form-control" name="citizen_id" value="<?=e((string)old('citizen_id',$tenant['citizen_id']??''))?>" required></div>
    <div class="col-md-4"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?=e((string)old('email',$tenant['email']??''))?>"></div>
    <div class="col-md-4"><label class="form-label">Ngày sinh</label><input class="form-control" type="date" name="date_of_birth" value="<?=e((string)old('date_of_birth',$tenant['date_of_birth']??''))?>"></div>
    <div class="col-md-4"><label class="form-label">Giới tính</label><select class="form-select" name="gender"><?php foreach(['male'=>'Nam','female'=>'Nữ','other'=>'Khác'] as $v=>$l):?><option value="<?=$v?>" <?=old('gender',$tenant['gender']??'other')===$v?'selected':''?>><?=$l?></option><?php endforeach;?></select></div>
    <div class="col-md-8"><label class="form-label">Địa chỉ thường trú</label><input class="form-control" name="address" value="<?=e((string)old('address',$tenant['address']??''))?>"></div>
    <div class="col-md-4"><label class="form-label">Liên hệ khẩn cấp</label><input class="form-control" name="emergency_contact" value="<?=e((string)old('emergency_contact',$tenant['emergency_contact']??''))?>"></div>
    <div class="col-md-4"><label class="form-label">Trạng thái</label><select class="form-select" name="status"><option value="active" <?=old('status',$tenant['status']??'active')==='active'?'selected':''?>>Hoạt động</option><option value="inactive" <?=old('status',$tenant['status']??'active')==='inactive'?'selected':''?>>Ngừng hoạt động</option></select></div>
</div>
