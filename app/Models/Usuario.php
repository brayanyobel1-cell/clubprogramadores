class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'us_id';

    protected $fillable = [
        'us_nombre','us_apellido','us_password','us_email',
        'fecha_registro','rol_id'
    ];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function proyectosCreados()
    {
        return $this->hasMany(Proyecto::class, 'creador_id');
    }
}
