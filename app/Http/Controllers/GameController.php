namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameController extends Controller {
    public function saveData(Request $request) {
        DB::table('maingame_data')->updateOrInsert(
            ['key' => $request->key],
            ['content' => $request->content, 'updated_at' => now()]
        );
        return response()->json(['status' => 'success']);
    }

    public function loadData($key) {
        $data = DB::table('maingame_data')->where('key', $key)->first();
        return response()->json($data);
    }
}