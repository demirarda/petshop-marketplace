<?php

namespace App\Controllers;

use App\Models\Coupon;
use App\Models\CouponRestriction;
use App\Models\CouponUsage;

class CouponController extends Controller
{
    public function validateCoupon()
    {
        $data = $_POST;
        $rules = [
            'code' => 'required|min:3|max:20'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $coupon = Coupon::findByCode($data['code']);
        
        if (!$coupon) {
            $this->json(['success' => false, 'message' => 'Geçersiz kupon kodu.'], 404);
            return;
        }

        if (!$coupon->isValid()) {
            $this->json([
                'success' => false, 
                'message' => $coupon->getValidityText()
            ], 400);
            return;
        }

        // Get cart data for validation
        $cartTotal = (float)($data['cart_total'] ?? 0);
        $cartItems = $data['cart_items'] ?? [];

        $discountResult = $coupon->calculateDiscount($cartTotal, $cartItems);
        
        if (!$discountResult['success']) {
            $this->json([
                'success' => false, 
                'message' => $discountResult['error']
            ], 400);
            return;
        }

        // Check user usage limit if authenticated
        if ($this->requireAuth(false) && !$coupon->canBeUsedByUser($this->user->id)) {
            $this->json([
                'success' => false, 
                'message' => 'Bu kuponu daha fazla kullanamazsınız.'
            ], 400);
            return;
        }

        $this->json([
            'success' => true,
            'coupon' => $coupon,
            'discount_amount' => $discountResult['discount_amount'],
            'discount_text' => $coupon->getDiscountText()
        ]);
    }

    public function index()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $coupons = Coupon::orderBy('created_at', 'DESC')->all();

        $data = [
            'coupons' => $coupons
        ];

        $this->render('admin.coupons.index', $data);
    }

    public function create()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $this->render('admin.coupons.create');
    }

    public function store()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'code' => 'required|min:3|max:20|unique:coupons,code',
            'name' => 'required|min:3|max:100',
            'discount_type' => 'required|in:percentage,fixed_amount,free_shipping',
            'discount_value' => 'required|numeric|min:0.01',
            'minimum_amount' => 'numeric|min:0',
            'maximum_discount' => 'numeric|min:0',
            'usage_limit' => 'integer|min:1',
            'user_limit' => 'integer|min:1',
            'start_date' => 'date',
            'end_date' => 'date|after_or_equal:start_date'
        ];

        if (!$this->validate($data, $rules)) {
            $this->back();
            return;
        }

        $coupon = new Coupon([
            'code' => strtoupper(trim($data['code'])),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'discount_type' => $data['discount_type'],
            'discount_value' => $data['discount_value'],
            'minimum_amount' => $data['minimum_amount'] ?? 0,
            'maximum_discount' => $data['maximum_discount'] ?? null,
            'usage_limit' => $data['usage_limit'] ?? null,
            'user_limit' => $data['user_limit'] ?? 1,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'created_by' => $this->user->id
        ]);

        if ($coupon->save()) {
            // Add restrictions
            $this->addRestrictions($coupon->id, $data);

            $this->flash('success', 'Kupon başarıyla oluşturuldu.');
            $this->redirect('/admin/coupons');
        } else {
            $this->flash('error', 'Kupon oluşturulamadı.');
            $this->back();
        }
    }

    public function edit($id)
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $coupon = Coupon::find($id);
        if (!$coupon) {
            $this->render('errors.404');
            return;
        }

        $data = [
            'coupon' => $coupon,
            'restrictions' => $coupon->restrictions()->all()
        ];

        $this->render('admin.coupons.edit', $data);
    }

    public function update($id)
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $coupon = Coupon::find($id);
        if (!$coupon) {
            $this->render('errors.404');
            return;
        }

        $data = $_POST;
        $rules = [
            'name' => 'required|min:3|max:100',
            'discount_type' => 'required|in:percentage,fixed_amount,free_shipping',
            'discount_value' => 'required|numeric|min:0.01',
            'minimum_amount' => 'numeric|min:0',
            'maximum_discount' => 'numeric|min:0',
            'usage_limit' => 'integer|min:1',
            'user_limit' => 'integer|min:1',
            'start_date' => 'date',
            'end_date' => 'date|after_or_equal:start_date'
        ];

        if (!$this->validate($data, $rules)) {
            $this->back();
            return;
        }

        $coupon->name = $data['name'];
        $coupon->description = $data['description'] ?? null;
        $coupon->discount_type = $data['discount_type'];
        $coupon->discount_value = $data['discount_value'];
        $coupon->minimum_amount = $data['minimum_amount'] ?? 0;
        $coupon->maximum_discount = $data['maximum_discount'] ?? null;
        $coupon->usage_limit = $data['usage_limit'] ?? null;
        $coupon->user_limit = $data['user_limit'] ?? 1;
        $coupon->start_date = $data['start_date'] ?? null;
        $coupon->end_date = $data['end_date'] ?? null;
        $coupon->is_active = isset($data['is_active']) ? 1 : 0;

        if ($coupon->save()) {
            // Update restrictions
            $this->updateRestrictions($coupon->id, $data);

            $this->flash('success', 'Kupon başarıyla güncellendi.');
            $this->redirect('/admin/coupons');
        } else {
            $this->flash('error', 'Kupon güncellenemedi.');
            $this->back();
        }
    }

    public function destroy($id)
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $coupon = Coupon::find($id);
        if (!$coupon) {
            $this->json(['success' => false, 'message' => 'Kupon bulunamadı.'], 404);
            return;
        }

        // Check if coupon has been used
        if ($coupon->usage_count > 0) {
            $this->json(['success' => false, 'message' => 'Kullanılmış kuponlar silinemez.'], 400);
            return;
        }

        if ($coupon->delete()) {
            $this->json(['success' => true, 'message' => 'Kupon silindi.']);
        } else {
            $this->json(['success' => false, 'message' => 'Kupon silinemedi.'], 500);
        }
    }

    public function toggleStatus($id)
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $coupon = Coupon::find($id);
        if (!$coupon) {
            $this->json(['success' => false, 'message' => 'Kupon bulunamadı.'], 404);
            return;
        }

        $coupon->is_active = $coupon->is_active ? 0 : 1;
        
        if ($coupon->save()) {
            $status = $coupon->is_active ? 'aktif' : 'pasif';
            $this->json(['success' => true, 'message' => "Kupon {$status} edildi."]);
        } else {
            $this->json(['success' => false, 'message' => 'Durum değiştirilemedi.'], 500);
        }
    }

    public function usage($id)
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $coupon = Coupon::find($id);
        if (!$coupon) {
            $this->render('errors.404');
            return;
        }

        $usages = CouponUsage::where('coupon_id', '=', $id)
                            ->orderBy('used_at', 'DESC')
                            ->all();

        $data = [
            'coupon' => $coupon,
            'usages' => $usages,
            'stats' => CouponUsage::getUsageStats($id)
        ];

        $this->render('admin.coupons.usage', $data);
    }

    public function getAvailableCoupons()
    {
        $coupons = Coupon::getActiveCoupons();

        $this->json([
            'success' => true,
            'data' => $coupons
        ]);
    }

    private function addRestrictions($couponId, $data)
    {
        if (!isset($data['restrictions']) || !is_array($data['restrictions'])) {
            return;
        }

        foreach ($data['restrictions'] as $restriction) {
            if (empty($restriction['type']) || empty($restriction['value'])) {
                continue;
            }

            $couponRestriction = new CouponRestriction([
                'coupon_id' => $couponId,
                'restriction_type' => $restriction['type'],
                'restriction_value' => $restriction['value']
            ]);

            $couponRestriction->save();
        }
    }

    private function updateRestrictions($couponId, $data)
    {
        // Delete existing restrictions
        $this->db->delete('coupon_restrictions', 'coupon_id = ?', [$couponId]);

        // Add new restrictions
        $this->addRestrictions($couponId, $data);
    }

    private function getValidationErrors()
    {
        return $_SESSION['errors'] ?? [];
    }

    private function db()
    {
        return \Core\Database::getInstance();
    }
}
