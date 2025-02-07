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

/* admin/admin_calendar/show_add_user_quantity.html.twig */
class __TwigTemplate_03f02c788654d86624c21ab88be1dd9a extends Template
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
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 3
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_calendar/show_add_user_quantity.html.twig", 3);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Ajouter quantité";
        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        yield "    <h1>Ajouter un utilisateur/quantité</h1>
    
 <div id=\"stockErrorMessage\"></div>

    ";
        // line 13
        yield "    ";
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_start', ["attr" => ["id" => "quantityForm"]]);
        yield "
    ";
        // line 14
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(($context["form"] ?? null), 'widget');
        yield "

    ";
        // line 17
        yield "    <button id=\"submitButton\" type=\"submit\" disabled>Enregistrer</button>
    ";
        // line 18
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_end');
        yield "

<p>Un mail avec un lien de paiement sera envoyé à l'utilisateur</p>
    <a href=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_user", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 21)]), "html", null, true);
        yield "\">Retour à la séance</a>
";
        yield from [];
    }

    // line 23
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 24
        yield "<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get references to the elements
    var quantityInput = document.getElementById('";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "quantity", [], "any", false, false, false, 27), "vars", [], "any", false, false, false, 27), "id", [], "any", false, false, false, 27), "html", null, true);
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
        var isFormValid = quantity > 0 && quantity <= ";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "stock", [], "any", false, false, false, 42), "html", null, true);
        yield " && ";
        yield ((($context["isStockValid"] ?? null)) ? ("true") : ("false"));
        yield ";
        submitButton.disabled = !isFormValid;

        // Update error message
        if (quantity > ";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "stock", [], "any", false, false, false, 46), "html", null, true);
        yield ") {
            errorMessage.textContent = 'Stock insuffisant';
        } else {
            errorMessage.textContent = '';
        }
    }
});
</script>

</script>


";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_calendar/show_add_user_quantity.html.twig";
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
        return array (  142 => 46,  133 => 42,  115 => 27,  110 => 24,  103 => 23,  96 => 21,  90 => 18,  87 => 17,  82 => 14,  77 => 13,  71 => 8,  64 => 7,  53 => 5,  42 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_calendar/show_add_user_quantity.html.twig", "/var/www/symfony/templates/admin/admin_calendar/show_add_user_quantity.html.twig");
    }
}
