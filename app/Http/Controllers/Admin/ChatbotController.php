<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChatbotRequest;
use App\Http\Requests\StoreServiceRequest;
use App\Repositories\ServiceRepository;
use Illuminate\Support\Str;
use App\Http\Traits\QueryTraits;
use App\Repositories\ServiceTypeRepository;
use Illuminate\Http\Request;
use App\Repositories\ChatbotRepository;

class ChatbotController extends Controller
{
    use QueryTraits;
    protected $chatbotRepository;

    public function __construct(ChatbotRepository $chatbotRepository)
    {
        $this->chatbotRepository = $chatbotRepository;
    }

    public function index()
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        $datas = $this->chatbotRepository->all();

        // dd($datas);
        return view('admin.chatbots.index', compact('user', 'username', 'datas'));
    }

    public function create(){
        $user = $this->getUser();
        $username = $this->getUserName();
        return view('admin.chatbots.create', compact('user', 'username'));
    }



    public function store(ChatbotRequest $request)
    {
        try {
            $chatbot = $this->chatbotRepository->create($request->validated());
            return response()->json([
                'status' => 'success',
                'message'=> 'Chatbot created successfully',
                'data' => $chatbot
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create chatbot',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        $data      = $this->chatbotRepository->find($id);
        return view('admin.services.edit', compact('user', 'username', 'data'));
    }

    public function update(StoreServiceRequest $request, $id)
    {
        try {
            $chatbot = $this->chatbotRepository->update($id, $request->validated());
            return response()->json([
                'status' => 'success',
                'message'=> 'Chatbot updated successfully',
                'data' => $chatbot
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update service',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->chatbotRepository->delete($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Chatbot deleted successfully'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete service type',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroyAll(Request $request)
    {
        try {
            $this->chatbotRepository->deleteAll();
            return response()->json([
                'status' => 'success',
                'message' => 'Chatbots deleted successfully'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete chatbots',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function retrain(Request $request)
    {
        try {
            $this->chatbotRepository->retrain();
            return response()->json([
                'status' => 'success',
                'message' => 'Chatbots retrained successfully'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrain chatbots',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    
}
