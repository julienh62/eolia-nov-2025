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

/* activity/index.html.twig */
class __TwigTemplate_968907d703f8cc094345b8771ff7499f extends Template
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
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.html.twig", "activity/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "activity index";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    <h1>Les séances</h1>

";
        // line 9
        yield "
    <div class=\"onlydesktop\">

      <table class=\"tableau\">
        <thead class=\"tableau\">
            <tr>
                <th>Id</th>
                <th>Titre</th>
                <th>Start</th>
                <th>End</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>action</th>
                 <th>action</th>

            </tr>
        </thead>
        <tbody>
          ";
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["activities"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["activity"]) {
            // line 28
            yield "            <tr>
                <td class=\"tableau\">";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "id", [], "any", false, false, false, 29), "html", null, true);
            yield "</td>
                <td class=\"tableau\">";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "title", [], "any", false, false, false, 30), "html", null, true);
            yield "</td>
                <td class=\"tableau\">  ";
            // line 31
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "formattedStartDate", [], "any", false, false, false, 31)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "formattedStartDate", [], "any", false, false, false, 31)), "html", null, true)) : (""));
            yield "</td>
                <td class=\"tableau\">";
            // line 32
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "formattedEndDate", [], "any", false, false, false, 32)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "formattedEndDate", [], "any", false, false, false, 32)), "html", null, true)) : (""));
            yield "</td>

                <td class=\"tableau\">";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "price", [], "any", false, false, false, 34)), "html", null, true);
            yield "</td>
                <td class=\"tableau\">";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "stock", [], "any", false, false, false, 35), "html", null, true);
            yield "</td>
                <td class=\"tableau\">
                    <a href=\"";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_activitie_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "id", [], "any", false, false, false, 37)]), "html", null, true);
            yield "\">détails</a>
                </td>
                 <td class=\"tableau\">
                    <a href=\"";
            // line 40
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_add", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "id", [], "any", false, false, false, 40)]), "html", null, true);
            yield "\">ajouter au panier</a>
                </td>

            </tr>
          ";
            $context['_iterated'] = true;
        }
        // line 48
        if (!$context['_iterated']) {
            // line 45
            yield "                 <tr>
                     <td>Aucune correspondance trouvée</td>
                 </tr>
          ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['activity'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 49
        yield "          
        </tbody>
      </table>
    </div>
    <div class=\"onlymobil\">
        ";
        // line 54
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["activities"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["activity"]) {
            // line 55
            yield "

          

            <h3>Start</h3>
            <p>";
            // line 60
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "start", [], "any", false, false, false, 60)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "start", [], "any", false, false, false, 60), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</p>

            <h3>End</h3>
            <p>";
            // line 63
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "end", [], "any", false, false, false, 63)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "end", [], "any", false, false, false, 63), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</p>

            <h3>Prix</h3>
            <p>";
            // line 66
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "price", [], "any", false, false, false, 66)), "html", null, true);
            yield "</p>

            <h3>Stock</h3>
            <p>";
            // line 69
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["activity"], "stock", [], "any", false, false, false, 69), "html", null, true);
            yield "</p>





            <hr>



        ";
            $context['_iterated'] = true;
        }
        // line 83
        if (!$context['_iterated']) {
            // line 80
            yield "
            <p>Aucune correspondance trouvée</p>

        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['activity'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 84
        yield "
    </div>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "activity/index.html.twig";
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
        return array (  217 => 84,  208 => 80,  206 => 83,  191 => 69,  185 => 66,  179 => 63,  173 => 60,  166 => 55,  161 => 54,  154 => 49,  145 => 45,  143 => 48,  134 => 40,  128 => 37,  123 => 35,  119 => 34,  114 => 32,  110 => 31,  106 => 30,  102 => 29,  99 => 28,  94 => 27,  74 => 9,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "activity/index.html.twig", "/var/www/symfony/templates/activity/index.html.twig");
    }
}
