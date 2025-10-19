<?php

namespace App\Http\Controllers\Api;

use App\Models\ExamDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ApiController extends BaseController
{
    public function submitForm(Request $request)
    {
        $v = Validator::make($request->all(), [
            'full_name' => 'required|string|max:150',
            'father_name' => 'required|string|max:150',
            'dob' => 'required|date_format:Y-m-d',
            'course' => 'required|string|max:100',
            'roll_number' => 'required|string|unique:exam_details',
            'address' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($v->fails())
            return $this->fail('Validation error', $v->errors(), 422);

        $user = auth()->user();

        if (ExamDetail::where('user_id', $user->id)->exists()) {
            return $this->fail('You have already submitted your exam form.', null, 409);
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        $exam = ExamDetail::create([
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'father_name' => $request->father_name,
            'dob' => $request->dob,
            'course' => $request->course,
            'roll_number' => $request->roll_number,
            'address' => $request->address,
            'photo' => $photoPath,
            'payment_status' => 'pending'
        ]);

        return $this->success($exam, 'Exam form submitted successfully', 201);
    }

    public function myForm()
    {
        $exam = ExamDetail::where('user_id', auth()->id())->first();

        if (!$exam)
            return $this->fail('No exam details found', null, 404);

        $exam->photo_url = $exam->photo ? asset('storage/' . $exam->photo) : null;
        $exam->receipt_url = $exam->receipt_pdf ? asset('storage/' . $exam->receipt_pdf) : null;

        return $this->success($exam, 'Exam details fetched successfully');
    }

    public function initiatePayment(Request $request)
    {
        $v = Validator::make($request->all(), [
            'exam_detail_id' => 'required|exists:exam_details,id',
            'amount' => 'required|numeric|min:1',
            'gateway' => 'required|in:razorpay,stripe'
        ]);

        if ($v->fails())
            return $this->fail('Validation error', $v->errors(), 422);

        $exam = ExamDetail::find($request->exam_detail_id);
        if ($exam->user_id !== auth()->id())
            return $this->fail('Access denied', null, 403);

        $orderId = 'ORD-' . strtoupper(Str::random(10));

        return $this->success([
            'order_id' => $orderId,
            'gateway' => $request->gateway,
            'amount' => $request->amount
        ], 'Payment initialized successfully');
    }

    public function verifyPayment(Request $request)
    {
        $v = Validator::make($request->all(), [
            'exam_detail_id' => 'required|exists:exam_details,id',
            'transaction_id' => 'required|string',
            'status' => 'required|in:success,failed',
            'amount' => 'required|numeric'
        ]);

        if ($v->fails())
            return $this->fail('Validation error', $v->errors(), 422);

        $exam = ExamDetail::find($request->exam_detail_id);
        if ($exam->user_id !== auth()->id())
            return $this->fail('Access denied', null, 403);

        $exam->update([
            'payment_status' => $request->status,
            'transaction_id' => $request->transaction_id
        ]);

        if ($request->status === 'success') {
            $dir = storage_path('app/public/receipts');
            if (!file_exists($dir))
                mkdir($dir, 0777, true);

            $pdf = Pdf::loadView('pdf.receipt', [
                'exam' => $exam,
                'amount' => $request->amount,
                'transaction_id' => $request->transaction_id,
                'date' => now()->format('d M Y, h:i A')
            ]);

            $file = "receipts/receipt_{$exam->id}.pdf";
            $pdf->save(storage_path("app/public/{$file}"));

            $exam->update(['receipt_pdf' => $file]);
        }

        return $this->success([
            'payment_status' => $exam->payment_status,
            'receipt_url' => $exam->receipt_pdf ? asset('storage/' . $exam->receipt_pdf) : null
        ], 'Payment processed successfully');
    }
}
