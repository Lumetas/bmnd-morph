<?php

namespace BMND\Morph;

class View
{
	private static string $viewsPath;
	private ?string $extendedTemplate = null;
	private array $data = [];
	private $currentSection = null;
	private string $template;
	private array $sections = [];

	private string $templateContent;

	public static function setup(string $viewsPath)
	{
		self::$viewsPath = $viewsPath;
	}

    public function __construct(string $template, array $data = [])
    {
        $this->template = $template;
        $this->data = $data;
    }

    public function __get(string $name)
    {
        return $this->data[$name] ?? null;
    }

    public function __set(string $name, $value): void
    {
        $this->data[$name] = $value;
    }

    public function __toString(): string
    {
        return $this->render();
    }


	public function prepare(string $template): string
	{
		// Обработка extends - теперь принимает как одинарные, так и двойные кавычки
		$template = preg_replace('/@extends\(\s*([\'"])(.+?)\1\s*\)/', '<?php $this->extends($1$2$1); ?>', $template);

		// Обработка функций
		$template = preg_replace('/\{\{\{\s*(.+?)\s*\}\}\}/', '<?= htmlspecialchars($1); ?>', $template);

		// Обработка section - аналогично extends
		$template = preg_replace('/@section\(\s*([\'"])(.+?)\1\s*\)/', '<?php $this->section($1$2$1); ?>', $template);
		$template = str_replace('@endsection', '<?php $this->endSection(); ?>', $template);

		// Обработка EEF (конец всего)
		$template = str_replace('@EOF', '', $template);

		$template = preg_replace('/@yield\(\s*([\'"])(.+?)\1\s*\)/', '<?= $this->yield($1$2$1) ?>', $template);

		// Обработка переменных - добавлена поддержка пробелов внутри {{ }}
		$template = preg_replace('/\{\{\s*(.+?)\s*\}\}/', '<?= htmlspecialchars($$1 ?? null, ENT_QUOTES) ?>', $template);

		// Обработка циклов - теперь учитывает разные кавычки и пробелы
		$template = preg_replace_callback('/@loop\(\s*(.+?)\s*,\s*([\'"])(.+?)\2\s*\)/', function ($matches) {
			return "<?php foreach({$matches[1]} as \${$matches[3]}): ?>";
		}, $template);
		$template = str_replace('@endloop', '<?php endforeach; ?>', $template);

		// Обработка свойств объектов и массивов - добавлена поддержка пробелов
		$template = preg_replace('/\{\{\s*(.+?)->(.+?)\s*\}\}/', '<?= htmlspecialchars($$1->$2 ?? null, ENT_QUOTES) ?>', $template);
		$template = preg_replace('/\{\{\s*(.+?)\[(.+?)\]\s*\}\}/', '<?= htmlspecialchars($$1[$2] ?? null, ENT_QUOTES) ?>', $template);

		return $template;
	}


	public function render(): string
	{
		$templatePath = self::$viewsPath . '/' . $this->template . '.morph.php';

		if (!file_exists($templatePath)) {
			throw new \Exception("View [{$this->template}] not found at: {$templatePath}");
		}

		$content = file_get_contents($templatePath);

		$content = $this->prepare($content);

		extract($this->data);
		ob_start();
		eval('?>' . $content);
		$content = ob_get_clean();

		if ($this->extendedTemplate) {
			return $this->renderExtendedTemplate();
		}

		return $content;
	}


    private function renderExtendedTemplate(): string
    {
        $layoutPath = self::$viewsPath . '/' . $this->extendedTemplate . '.morph.php';
        if (!file_exists($layoutPath)) {
            throw new \Exception("Layout [{$this->extendedTemplate}] not found");
        }

        $layoutContent = file_get_contents($layoutPath);
		$layoutContent = $this->prepare($layoutContent);

        extract($this->data);
        ob_start();
        eval('?>' . $layoutContent);
        return ob_get_clean();
    }

    public function section(string $name): void
    {
        $this->currentSection = $name;
        ob_start();
    }

    public function extends(string $template): void
    {
        $this->extendedTemplate = $template;
    }

    public function yield(string $name): string
    {
        return $this->sections[$name] ?? '';
    }


    public function endSection(): void
    {
        if ($this->currentSection) {
            $this->sections[$this->currentSection] = ob_get_clean();
            $this->currentSection = '';
        }
    }

}
