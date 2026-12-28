<?php
class Menu_Item
{
    private $_config;
    private $_key;

    public function __construct($key, array $item_config, Menu $menu)
    {
        $this->_key = $key;
        $this->_config = array_merge(self::get_default_config(), $item_config);
        
        // Перевод заголовка и подсказки
        $this->_config['title'] = __($this->_config['title']);
        $this->_config['tooltip'] = __($this->_config['tooltip']);
        
        // Добавляем иконку (если есть)
        if (!empty($this->_config['icon'])) {
            $this->_config['title'] = $this->_render_icon() . $this->_config['title'];
        }
        
        // Преобразуем относительный URL в абсолютный
        if (!preg_match('#^https?://#', $this->_config['url'])) {
            $this->_config['url'] = URL::site($this->_config['url']);
        }
        
        // Создаём подпункты (siblings)
        if (!empty($item_config['items'])) {
            foreach ($item_config['items'] as $sub_key => $sub_item) {
                $this->_config['siblings'][] = new Menu_Item($sub_key, $sub_item, $menu);
            }
        }
    }

    public static function get_default_config()
    {
        return [
            'classes'    => [],
            'icon'       => null,
            'siblings'   => [],
            'title'      => null,
            'tooltip'    => null,
            'url'        => '#',
            'visible'    => true,
            'attributes' => []
        ];
    }

    private function _render_icon()
    {
        return ''; // Иконки рендерятся во view, можно убрать этот метод
    }

    public function __toString()
    {
        if ($this->is_link_empty()) {
            return '';
        }
        $attributes = array_merge(['title' => $this->_config['tooltip']], $this->_config['attributes']);
        return HTML::anchor($this->_config['url'], $this->_config['title'], $attributes);
    }

    public function is_link_empty()
    {
        return $this->_config['url'] === '#' && $this->_config['title'] === null;
    }

    public function has_siblings()
    {
        return count($this->_config['siblings']) > 0;
    }

    public function add_class($class)
    {
        if (!in_array($class, $this->_config['classes'])) {
            $this->_config['classes'][] = $class;
        }
        return $this;
    }

    public function remove_class($class)
    {
        $key = array_search($class, $this->_config['classes']);
        if ($key !== false) unset($this->_config['classes'][$key]);
        return $this;
    }

    public function is_visible()
    {
        return $this->_config['visible'];
    }

    public function get_classes()
    {
        return implode(' ', $this->_config['classes']);
    }

    public function get_key()
    {
        return $this->_key;
    }

    public function __get($name)
    {
        return isset($this->_config[$name]) ? $this->_config[$name] : null;
    }
    
    public function __set($name, $value)
    {
        $this->_config[$name] = $value;
    }
}
