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

/* admin/admin_staff/index.html.twig */
class __TwigTemplate_98fc8e937a7b999f5f8e1cc8cb90fd8c extends Template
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
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_staff/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Staff index";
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
        yield "    <h1>Staff index</h1>

    <div class=\"onlydesktop\">
        <table class=\"tableau\">
            <thead class=\"tableau\">
                <tr>
                    <th class=\"colonnetableau\">FullName</th>
                    <th class=\"colonnetableau\">actions</th>
                    <th class=\"colonnetableau\">actions</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 18
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable($context["staff"]);
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["staff"]) {
            // line 19
            yield "                <tr>
                    <td class=\"colonnetableaux\">";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "fullName", [], "any", false, false, false, 20), "html", null, true);
            yield "</td>
                    
                    <td class=\"colonnetableaux\">
                        <a href=\"";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staff_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "id", [], "any", false, false, false, 23)]), "html", null, true);
            yield "\"> Voir </a>
                    </td>
                    <td class=\"colonnetableaux\">
                        <a href=\"";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staff_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "id", [], "any", false, false, false, 26)]), "html", null, true);
            yield "\"> éditer </a>
                    </td>
                
            ";
            $context['_iterated'] = true;
        }
        // line 33
        if (!$context['_iterated']) {
            // line 30
            yield "                <tr>
                    <td>Aucune correspondance trouvée</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['staff'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 34
        yield "            </tbody>
        </table>
    </div>

    <div class=\"onlymobil\">
       ";
        // line 39
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable($context["staff"]);
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["staff"]) {
            // line 40
            yield "            <p>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "fullName", [], "any", false, false, false, 40), "html", null, true);
            yield "</p>
            <p>
                <a href=\"";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staff_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "id", [], "any", false, false, false, 42)]), "html", null, true);
            yield "\">Voir</a>
            </p>
            <p>
                <a href=\"";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staff_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "id", [], "any", false, false, false, 45)]), "html", null, true);
            yield "\"> Éditer </a>
            </p>
     
        ";
            $context['_iterated'] = true;
        }
        // line 50
        if (!$context['_iterated']) {
            // line 49
            yield "            <p>Aucune Staff pour l'instant </p>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['staff'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 51
        yield "        
    </div>
       <a class=\"asous\" href=\"";
        // line 53
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staff_new");
        yield "\">Créer un nouveau staff</a>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_staff/index.html.twig";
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
        return array (  168 => 53,  164 => 51,  157 => 49,  155 => 50,  147 => 45,  141 => 42,  135 => 40,  130 => 39,  123 => 34,  114 => 30,  112 => 33,  104 => 26,  98 => 23,  92 => 20,  89 => 19,  84 => 18,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_staff/index.html.twig", "/var/www/symfony/templates/admin/admin_staff/index.html.twig");
    }
}
