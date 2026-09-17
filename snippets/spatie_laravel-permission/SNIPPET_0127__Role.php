<?php
/**
 * spatie_laravel-permission:SNIPPET_0127
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Role.php
 * Linhas ......: 33-226
 * Tipo ........: class
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Other, Poor Naming, Unnecessary Else, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @property int|string $id
 * @property string $name
 * @property string $guard_name
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 * @property-read Collection<int, Permission> $permissions
 * @property-read Collection<int, Model> $users
 */
class Role extends Model implements RoleContract
{
    use HasAssignedModels;
    use HasPermissions;
    use RefreshesPermissionCache;
    protected $guarded = [];
    public function __construct(array $attributes = [])
    {
        $attributes['guard_name'] ??= Guard::getDefaultName(static::class);
        parent::__construct($attributes);
        $this->guarded[] = $this->primaryKey;
        $this->table = Config::rolesTable() ?: parent::getTable();
    }
    /**
     * @return RoleContract|Role
     *
     * @throws RoleAlreadyExists
     */
    public static function create(array $attributes = [])
    {
        $attributes['guard_name'] ??= Guard::getDefaultName(static::class);
        $attributes['name'] = enum_value($attributes['name']);
        $params = ['name' => $attributes['name'], 'guard_name' => $attributes['guard_name']];
        $registrar = app(PermissionRegistrar::class);
        if ($registrar->teams) {
            $teamsKey = $registrar->teamsKey;
            if (array_key_exists($teamsKey, $attributes)) {
                $params[$teamsKey] = $attributes[$teamsKey];
            } else {
                $attributes[$teamsKey] = getPermissionsTeamId();
            }
        }
        if (static::findByParam($params)) {
            throw RoleAlreadyExists::create($attributes['name'], $attributes['guard_name']);
        }
        return static::query()->create($attributes);
    }
    /**
     * A role may be given various permissions.
     */
    public function permissions(): BelongsToMany
    {
        $registrar = app(PermissionRegistrar::class);
        return $this->belongsToMany(Config::permissionModel(), Config::roleHasPermissionsTable(), $registrar->pivotRole, $registrar->pivotPermission);
    }
    /**
     * A role belongs to some users of the model associated with its guard.
     */
    public function users(): BelongsToMany
    {
        return $this->morphedByMany(getModelForGuard($this->attributes['guard_name'] ?? config('auth.defaults.guard')), 'model', Config::modelHasRolesTable(), app(PermissionRegistrar::class)->pivotRole, Config::morphKey());
    }
    /**
     * Find a role by its name and guard name.
     *
     * @return RoleContract|Role
     *
     * @throws RoleDoesNotExist
     */
    public static function findByName(BackedEnum|string $name, ?string $guardName = null): RoleContract
    {
        $name = enum_value($name);
        $guardName ??= Guard::getDefaultName(static::class);
        $role = static::findByParam(['name' => $name, 'guard_name' => $guardName]);
        if (!$role) {
            throw RoleDoesNotExist::named($name, $guardName);
        }
        return $role;
    }
    /**
     * Find a role by its id (and optionally guardName).
     *
     * @return RoleContract|Role
     */
    public static function findById(int|string $id, ?string $guardName = null): RoleContract
    {
        $guardName ??= Guard::getDefaultName(static::class);
        $role = static::findByParam([(new static())->getKeyName() => $id, 'guard_name' => $guardName]);
        if (!$role) {
            throw RoleDoesNotExist::withId($id, $guardName);
        }
        return $role;
    }
    /**
     * Find or create role by its name (and optionally guardName).
     *
     * @return RoleContract|Role
     */
    public static function findOrCreate(BackedEnum|string $name, ?string $guardName = null): RoleContract
    {
        $name = enum_value($name);
        $guardName ??= Guard::getDefaultName(static::class);
        $attributes = ['name' => $name, 'guard_name' => $guardName];
        $role = static::findByParam($attributes);
        if (!$role) {
            $registrar = app(PermissionRegistrar::class);
            if ($registrar->teams) {
                $teamsKey = $registrar->teamsKey;
                $attributes[$teamsKey] = getPermissionsTeamId();
            }
            return static::query()->create($attributes);
        }
        return $role;
    }
    /**
     * Finds a role based on an array of parameters.
     *
     * @return RoleContract|Role|null
     */
    protected static function findByParam(array $params = []): ?RoleContract
    {
        $query = static::query();
        $registrar = app(PermissionRegistrar::class);
        if ($registrar->teams) {
            $teamsKey = $registrar->teamsKey;
            $query->where(fn($q) => $q->whereNull($teamsKey)->orWhere($teamsKey, $params[$teamsKey] ?? getPermissionsTeamId()));
            unset($params[$teamsKey]);
        }
        foreach ($params as $key => $value) {
            $query->where($key, $value);
        }
        return $query->first();
    }
    /**
     * Determine if the role may perform the given permission.
     *
     * @param  string|int|\Spatie\Permission\Contracts\Permission|BackedEnum  $permission
     *
     * @throws PermissionDoesNotExist|GuardDoesNotMatch
     */
    public function hasPermissionTo($permission, ?string $guardName = null): bool
    {
        if ($this->getWildcardClass()) {
            return $this->hasWildcardPermission($permission, $guardName);
        }
        $permission = $this->filterPermission($permission, $guardName);
        if (!$this->getGuardNames()->contains($permission->guard_name)) {
            throw GuardDoesNotMatch::create($permission->guard_name, $guardName ? collect([$guardName]) : $this->getGuardNames());
        }
        return $this->loadMissing('permissions')->permissions->contains($permission->getKeyName(), $permission->getKey());
    }
}
