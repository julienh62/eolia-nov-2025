<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/purchaseitem/edit_quantity.html.twig */
class __TwigTemplate_fdb75f10241b09f8504284e64ba55146 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 2
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/purchaseitem/edit_quantity.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 5
        yield " 
   <h1>Modifier la quantité</h1>
   <h2> Stock disponible : ";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "stock", [], "any", false, false, false, 7), "html", null, true);
        yield "  <h2>
 <div id=\"stockErrorMessage\"></div>
   
  ";
        // line 10
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_start', ["attr" => ["id" => "quantityForm"]]);
        yield "

";
        // line 13
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "quantity", [], "any", false, false, false, 13), 'row');
        yield "

  ";
        // line 16
        yield "    <button id=\"submitButton\" type=\"submit\" disabled>Modifier la quantité</button>
    ";
        // line 17
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_end');
        yield "

";
        // line 19
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_end');
        yield "

";
        yield from [];
    }

    // line 22
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 23
        yield "<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get references to the elements
    var quantityInput = document.getElementById('";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "quantity", [], "any", false, false, false, 26), "vars", [], "any", false, false, false, 26), "id", [], "any", false, false, false, 26), "html", null, true);
        yield "');
    var form = document.getElementById('quantityForm');
    var submitButton = document.getElementById('submitButton');
    var errorMessage = document.getElementById('stockErrorMessage');

    // Initial validation check
    validateForm();

    // Listen for changes in the quantity input
    quantityInput.addEventListener('input', function() {
        validateForm();
    });

    function validateForm() {
        var quantity = parseInt(quantityInput.value, 10);
        var isFormValid =  quantity <= ";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "stock", [], "any", false, false, false, 41), "html", null, true);
        yield " && ";
        yield ((($context["isStockValid"] ?? null)) ? ("true") : ("false"));
        yield ";
        submitButton.disabled = !isFormValid;

        // Update error message
        if (quantity > ";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "stock", [], "any", false, false, false, 45), "html", null, true);
        yield ") {
            errorMessage.textContent = 'Stock insuffisant';
        } else {
            errorMessage.textContent = '';
        }
    }
});
</script>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/purchaseitem/edit_quantity.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  134 => 45,  125 => 41,  107 => 26,  102 => 23,  95 => 22,  87 => 19,  82 => 17,  79 => 16,  74 => 13,  69 => 10,  63 => 7,  59 => 5,  52 => 4,  41 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/purchaseitem/edit_quantity.html.twig", "/var/www/symfony/templates/admin/purchaseitem/edit_quantity.html.twig");
    }
}
