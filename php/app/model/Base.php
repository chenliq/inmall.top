<?php

namespace app\model;

use app\service\StatusCode;
use DateTimeInterface;
use Eloquence\Behaviours\HasCamelCasing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use support\Model;

/**
 * 基础模型
 * @method static Model first(array|string $columns = ['*'])
 * @method static Model firstOrCreate(array $attributes = [], array $values = [])
 * @method static Builder from($table, $as = null)
 * @method static Builder select($columns = ['*'])
 * @method static Builder join($table, $first, $operator = null, $second = null, $type = 'inner', $where = false)
 * @method static Builder where($column, $operator = null, $value = null, $boolean = 'and')
 * @method static Builder whereIn($column, $values, $boolean = 'and', $not = false)
 * @method static Builder orWhere($column, $operator = null, $value = null)
 * @method static Builder whereNot($column, $operator = null, $value = null, $boolean = 'and')
 * @method static Builder orWhereNot($column, $operator = null, $value = null)
 * @method static Builder orderBy($column, $direction = 'asc')
 * @method static Builder with($relations, $callback = null)
 * @method static bool insert(array $values)
 * @method static bool update(array $values)
 * @method static int delete($id = null)
 * @method static int insertGetId(array $values, $sequence = null)
 * @method static bool updateOrInsert(array $attributes, array $values = [])
 */
class Base extends Model
{
    use HasCamelCasing;

    protected $dateFormat = 'Y-m-d H:i:s';

    protected $guarded = [];

    public static function boot(): void
    {
        parent::boot();

        /**
         * 如果模型有对应的观察器，则自动应用
         */
        $observerName = 'app\\model\\observers\\' . class_basename(static::class);
        if (class_exists($observerName)) {
            static::observe($observerName);
        }
    }

    /**
     * 获取当前模型对应的表名
     * @return string
     */
    public static function getTableName(): string
    {
        return (new static())->getTable();
    }

    /**
     * 为数组 JSON 序列化准备日期。
     *
     * @param  DateTimeInterface  $date
     *
     * @return string
     */
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    /**
     * 根据主键查询一条记录
     *
     * @param  int|string  $id
     * @param  string[]    $columns
     *
     * @return null|Model|static
     */
    public static function find(int|string $id, array $columns = ['*']): null|Model|static
    {
        return parent::query()->select($columns)->where([(new static())->getKeyName() => $id])->first();
    }

    /**
     * 根据条件查询一条记录
     *
     * @param  int|string|array  $filter
     *
     * @return static|Builder|array|Collection|Model|null
     */
    public static function fetchOne(int|string|array $filter): static|Builder|array|Collection|Model|null
    {
        if (isDigit($filter)) {
            return self::find($filter);
        } else {
            return static::query()->where($filter)->first();
        }
    }

    /**
     * 模型转换成JSON字符串
     *
     * @param  int  $options
     *
     * @return string
     */
    public function toJson($options = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE): string
    {
        return parent::toJson($options);
    }
}
