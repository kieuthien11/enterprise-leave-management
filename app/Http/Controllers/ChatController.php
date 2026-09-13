<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\Workflow;
use App\Models\WorkflowDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | 1. Lấy dữ liệu nghỉ phép của user
        |--------------------------------------------------------------------------
        */

        $leaveBalance = LeaveBalance::where(
            'user_id',
            $user->id
        )->first();

        $leaveRequests = LeaveRequest::with('leaveType')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(20)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 2. Lấy lịch sử chat
        |--------------------------------------------------------------------------
        */

        $history = ChatMessage::where('user_id', $user->id)
            ->latest()
            ->limit(20)
            ->get()
            ->reverse()
            ->values();

        $dataWF = [];
        $workflow = Workflow::query()->where('department_id', $user->department_id)->where('is_default', true)->first();
        if (!$workflow) {
            $workflow = Workflow::query()->where('department_id', $user->department_id)->first();
        }
        if (!$workflow) {
            $workflow = Workflow::query()->whereNull('department_id')->where('is_default', true)->first();
        }
        if (!$workflow) {
            $workflow = Workflow::query()->whereNull('department_id')->orderBy('created_at')->first();
        }
        
        if ($workflow) {
            $steps = [];
            $workflowDetails = WorkflowDetail::query()->with('position')
            ->where('workflow_id', $workflow->id)
            ->orderBy('order_by')
            ->get();
            foreach ($workflowDetails as $detail) {
                $steps[] = [
                    'position' => $detail['position']['name'],
                    'level' => $detail['order_by']
                ];
            }
            $dataWF = [
                'name' => $workflow?->name,
                'description' => $workflow?->description,
                'department' => $workflow->department?->name,
                'steps' => $steps,
            ];
        }
        
        /*
        |--------------------------------------------------------------------------
        | 3. Lưu câu hỏi của user
        |--------------------------------------------------------------------------
        */

        ChatMessage::create([
            'user_id' => $user->id,
            'role' => 'user',
            'message' => $request->message,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 4. Tạo context cho AI
        |--------------------------------------------------------------------------
        */

        $leaveData = [
            'remaining_days' => $leaveBalance?->remaining_days ?? 0,

            'requests' => $leaveRequests->map(function ($leave) {
                return [
                    'leave_type' => $leave->leaveType?->name,
                    'start_date' => $leave->start_date,
                    'start_period' => $leave->start_period,
                    'end_date' => $leave->end_date,
                    'end_period' => $leave->end_period,
                    'total_days' => $leave->total_days,
                    'status' => $leave->status,
                    'reason' => $leave->reason,
                ];
            })->values(),

            'workflow' => $dataWF,
        ];

        /*
        |--------------------------------------------------------------------------
        | 5. Tạo prompt
        |--------------------------------------------------------------------------
        */

        $systemPrompt = <<<PROMPT
Bạn là trợ lý AI của hệ thống quản lý nghỉ phép.

Nhiệm vụ của bạn:
- Giải đáp các câu hỏi liên quan đến nghỉ phép.
- Giải thích trạng thái đơn nghỉ phép.
- Giải thích số ngày phép còn lại.
- Giải thích quy trình phê duyệt nếu có dữ liệu.
- Trả lời ngắn gọn, rõ ràng bằng tiếng Việt.

QUY TẮC:
- Chỉ sử dụng dữ liệu được cung cấp.
- Không được tự bịa thông tin.
- Không được tự thay đổi số ngày phép.
- Không được tự approve hoặc reject đơn nghỉ phép.
- Nếu không có đủ dữ liệu, hãy nói rõ rằng không tìm thấy thông tin.
- Không tiết lộ dữ liệu của người dùng khác.

DỮ LIỆU NGHỈ PHÉP CỦA USER:
PROMPT;

        $systemPrompt .= "\n" . json_encode(
            $leaveData,
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );

        /*
        |--------------------------------------------------------------------------
        | 6. Gửi request tới OpenAI
        |--------------------------------------------------------------------------
        */

        $input = [];

        foreach ($history as $message) {
            $input[] = [
                'role' => $message->role === 'assistant'
                    ? 'assistant'
                    : 'user',
                'content' => $message->message,
            ];
        }

        $input[] = [
            'role' => 'user',
            'content' => $request->message,
        ];
       
        $response = Http::withToken(config('services.openai.api_key'))
            ->timeout(60)
            ->post('https://api.openai.com/v1/responses', [
                'model' => config('services.openai.model'),
                'instructions' => $systemPrompt,
                'input' => $input,
            ]);
        
        if ($response->failed()) {
            return response()->json([
                'message' => 'Không thể kết nối đến AI.',
                'error' => $response->json(),
            ], 500);
        }

        $result = $response->json();

        $aiMessage = $result['output_text'] ?? null;

        if (!$aiMessage) {
            foreach ($result['output'] ?? [] as $output) {
                foreach ($output['content'] ?? [] as $content) {
                    if (($content['type'] ?? '') === 'output_text') {
                        $aiMessage = $content['text'] ?? null;

                        if ($aiMessage) {
                            break 2;
                        }
                    }
                }
            }
        }

        if (!$aiMessage) {
            $aiMessage = 'AI không trả về câu trả lời.';
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Lưu câu trả lời
        |--------------------------------------------------------------------------
        */

        ChatMessage::create([
            'user_id' => $user->id,
            'role' => 'assistant',
            'message' => $aiMessage,
        ]);

        return response()->json([
            'message' => $aiMessage,
        ]);
    }

    public function history()
    {
        $user = auth()->user();

        $messages = ChatMessage::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }
}
