<?php

namespace Modules\Menu\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Menu\Models\Menu;
use Modules\Menu\Models\MenuCategory;
use Modules\Menu\Http\Requests\CreateMenuRequest;
use Modules\Menu\Http\Requests\UpdateMenuRequest;

class MenuController extends Controller
{

    public function listing($_, array $args)
    {
        $input = $args['input'] ?? [];

        return Menu::query()
            ->with(['category', 'media'])
            ->when(isset($input['keyword']), function ($query) use ($input) {
                $keyword = '%' . $input['keyword'] . '%';

                $query->where(fn ($query) => $query
                    ->where('name', 'like', $keyword)
                    ->orWhereHas('category', fn ($category) => $category
                        ->where('name', 'like', $keyword)
                        ->orWhere('slug', 'like', $keyword)));
            })
            ->get();
    }

    public function detail($_, array $args)
    {
        return Menu::find($args['menu_id']);
    }

    public function create(CreateMenuRequest $request)
    {
        $input = $request->validated();

        try {
            $data = Menu::create($this->columns($input));

            if (! empty($input['image'])) {
                $data->addMedia($input['image'])->toMediaCollection('menu_image');
            }
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }

        return [
            'status' => true,
            'message' => 'Menu created successfully',
            'data' => $data
        ];
    }

    public function update(UpdateMenuRequest $request)
    {
        $input = $request->validated();
        try {
            DB::beginTransaction();
            $data = Menu::find($input['menu_id']);
            if (!$data) {
                throw new \Exception('Menu not found');
            }

            $data->update($this->columns($input));

            if (! empty($input['image'])) {
                $data->addMedia($input['image'])->toMediaCollection('menu_image');
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return [
            'status' => true,
            'message' => 'Menu updated successfully',
            'data' => $data
        ];
    }

    public function delete(Request $request)
    {
        try {
            DB::beginTransaction();
            $data = Menu::find($request->menu_id);
            if (!$data) {
                throw new \Exception('Menu not found');
            }
            $data->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        return [
            'status' => true,
            'message' => 'Menu deleted successfully'
        ];
    }

    /** Turns the API's menu_* fields into menu_items columns, leaving out fields that were not sent. */
    protected function columns(array $input): array
    {
        $columns = [];

        foreach ([
            'menu_name' => 'name',
            'menu_slug' => 'slug',
            'menu_description' => 'description',
            'menu_price_cents' => 'price_sen',
            'menu_status' => 'status',
        ] as $field => $column) {
            if (array_key_exists($field, $input)) {
                $columns[$column] = $input[$field];
            }
        }

        if (isset($input['menu_type'])) {
            $columns['category_id'] = MenuCategory::where('slug', $input['menu_type'])->value('id');
        }

        return $columns;
    }
}
