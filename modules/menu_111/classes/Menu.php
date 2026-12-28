<?php
class Menu
{
    protected $_config;
    protected $_items = [];
    protected $_active_item_index;

    const DEFAULT_VIEW = 'templates/menu/sidebar';
    const CONFIG_DIR = 'menu';

    public function __construct(array $config)
    {
        $items = isset($config['items']) ? $config['items'] : [];
        unset($config['items']);
        $this->_config = array_merge(self::get_default_config(), $config);
        $this->_build_items($items);
    }

    private function _build_items(array $items)
    {
        foreach ($items as $key => $item) {
            $this->_items[$key] = new Menu_Item($key, $item, $this);
        }
        return $this;
    }

public static function factory($config_file)
{
    $config_path = APPPATH . 'config/' . self::CONFIG_DIR . '/' . $config_file . EXT;
    if (!file_exists($config_path)) {
        $config_path = MODPATH . 'menu/config/' . self::CONFIG_DIR . '/' . $config_file . EXT;
    }
    if (!file_exists($config_path)) {
        throw new Kohana_Exception('Menu config file not found: ' . $config_file);
    }
    $menu_config = require $config_path;
    if (!is_array($menu_config)) {
        throw new Kohana_Exception('Menu config must return an array');
    }
    if (empty($menu_config['view'])) {
        $menu_config['view'] = self::DEFAULT_VIEW;
    }
    return new static($menu_config);
}

    public static function get_default_config()
    {
        return [
            'active_item_class' => 'active',
            'view'              => self::DEFAULT_VIEW,
            'guess_active_item' => false
        ];
    }

    public function render()
    {
        if ($this->_config['guess_active_item'] && $this->_active_item_index === null) {
            $this->guess_active_item(Request::current());
        }
        return View::factory($this->_config['view'])
            ->set('menu', $this)
            ->render();
    }

    public function __toString()
    {
        return $this->render();
    }

    public function get_items()
    {
        return $this->_items;
    }

    public function get_visible_items()
    {
        $visible = [];
        foreach ($this->_items as $key => $item) {
            if ($item->is_visible()) {
                $visible[$key] = $item;
            }
        }
        return $visible;
    }

    public function set_current($id)
    {
        $item = $this->get_item($id);
        if (!$item) return false;
        
        foreach ($this->_items as &$it) {
            $it->remove_class($this->_config['active_item_class']);
        }
        $item->add_class($this->_config['active_item_class']);
        $this->_active_item_index = $id;
        return $item;
    }

    public function get_item($id)
    {
        if (isset($this->_items[$id])) {
            return $this->_items[$id];
        }
        foreach ($this->_items as $item) {
            if ($item->url === $id) {
                return $item;
            }
        }
        return false;
    }

    public function guess_active_item(Request $request)
    {
        return $this->set_current($request->uri());
    }

    public function __get($name)
    {
        return isset($this->_config[$name]) ? $this->_config[$name] : null;
    }

    // ===== ДОБАВЛЯЕМ ФИЛЬТРАЦИЮ ПО ПРАВАМ =====
    
    public function filter_by_flag($user_flag)
    {
        $permissions = Kohana::$config->load('menu/permissions')->as_array();
        $this->_apply_visibility($this->_items, $permissions, $user_flag);
        return $this;
    }

    private function _apply_visibility($items, $permissions, $user_flag)
    {
        if (!$items) return;
        foreach ($items as $item) {
            $key = $item->get_key();
            $required = isset($permissions[$key]) ? $permissions[$key] : [];
            if (!empty($required)) {
                $allowed = false;
                foreach ($required as $bit) {
                    if ($user_flag & (1 << $bit)) {
                        $allowed = true;
                        break;
                    }
                }
                $item->visible = $allowed;
            }
            if ($item->has_siblings()) {
                $this->_apply_visibility($item->siblings, $permissions, $user_flag);
            }
        }
    }
}
