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

/* admin/purchaseitem/update.html.twig */
class __TwigTemplate_83cb0b1123289fa6e3b6231a10e38f0b extends Template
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/purchaseitem/update.html.twig", 2);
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
   <h1>Modifier la commande</h1>

    ";
        // line 8
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_start');
        yield "

    ";
        // line 11
        yield "    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css\" rel=\"stylesheet\">

    ";
        // line 14
        yield "
     ";
        // line 15
        if (array_key_exists("purchaseItem", $context)) {
            // line 16
            yield "       
        <ul>
         
            <li> Date Actuelle : ";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["formatdate"] ?? null), "formatCustomDate", [CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activity", [], "any", false, false, false, 19), "start", [], "any", false, false, false, 19)], "method", false, false, false, 19), "html", null, true);
            yield "</li>          
            <li> Activité;  ";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityName", [], "any", false, false, false, 20), "html", null, true);
            yield "</li>

        </ul>
    ";
        }
        // line 24
        yield "    <div class=\"form-group\">
        <label for=\"new_date\">Nouvelle date :</label>
        ";
        // line 26
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "new_date", [], "any", false, false, false, 26), 'widget', ["attr" => ["class" => "form-control select2"]]);
        yield "
    </div>

    ";
        // line 29
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(($context["form"] ?? null), 'errors');
        yield "

    <div class=\"form-group\">
        ";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "quantity", [], "any", false, false, false, 32), 'row');
        yield "
    </div>
    <div class=\"form-group\">
        ";
        // line 35
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "activityPrice", [], "any", false, false, false, 35), 'row');
        yield "
    </div>

    <button class=\"btn btn-primary\">Update</button>
    ";
        // line 39
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_end');
        yield "

    ";
        // line 42
        yield "    <script src=\"https://code.jquery.com/jquery-3.6.0.min.js\"></script>

    ";
        // line 45
        yield "    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js\"></script>
    <script>
        // Activer Select2 pour le champ de la nouvelle date
        \$(document).ready(function() {
            \$('.select2').select2({
                // Options de configuration de Select2
            });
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
        return "admin/purchaseitem/update.html.twig";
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
        return array (  131 => 45,  127 => 42,  122 => 39,  115 => 35,  109 => 32,  103 => 29,  97 => 26,  93 => 24,  86 => 20,  82 => 19,  77 => 16,  75 => 15,  72 => 14,  68 => 11,  63 => 8,  58 => 5,  51 => 4,  40 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/purchaseitem/update.html.twig", "/var/www/symfony/templates/admin/purchaseitem/update.html.twig");
    }
}
