class ProgramadorController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::with('rol')->get();
        return view('programadores.index', compact('usuarios'));
    }
}
