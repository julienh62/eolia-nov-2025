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

/* admin/calendar/show.html.twig */
class __TwigTemplate_ebe8cb1313ad469f53abdd29ea58906c extends Template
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/calendar/show.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Calendar";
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
        yield "    <h1>Détail de la séancess ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 6), "html", null, true);
        yield "</h1>
 \t<img class=\"imgsite\" src=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "image", [], "any", false, false, false, 7), "html", null, true);
        yield "\" alt=\"Image de ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 7), "html", null, true);
        yield "\">
    <table class=\"table\">
        <tbody>
            <tr>
                <th>Id</th>
                <td>";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 12), "html", null, true);
        yield "</td>
            </tr>
            <tr>
                <th>Titre</th>
                <td>";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 16), "html", null, true);
        yield "</td>
            </tr>



            <tr>
                <th>Date de début</th>
                <td>";
        // line 23
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 23)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 23), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield "</td>
            </tr>
            <tr>
                <th>Date de fin</th>
                <td>";
        // line 27
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "end", [], "any", false, false, false, 27)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "end", [], "any", false, false, false, 27), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield "</td>
            </tr>
              <tr>
                <th>Prix</th>
                <td>";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "price", [], "any", false, false, false, 31), "html", null, true);
        yield "</td>
            </tr>
            <tr>
                <th>Quantité</th>
                <td>";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "stock", [], "any", false, false, false, 35), "html", null, true);
        yield "</td>
            </tr>
            
        
        </tbody>
    </table>
    <div class=\"action\">
       <a href=\"";
        // line 42
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_agenda");
        yield "\">Retour à l'agenda</a>

      <a href=\"";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 44)]), "html", null, true);
        yield "\">modifier</a>
       ";
        // line 45
        yield Twig\Extension\CoreExtension::include($this->env, $context, "admin/calendar/_delete_form.html.twig");
        yield "

       <a href=\"";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_user", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 47)]), "html", null, true);
        yield "\">voir le détails des réservations</a>
     </div>

      
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/calendar/show.html.twig";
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
        return array (  147 => 47,  142 => 45,  138 => 44,  133 => 42,  123 => 35,  116 => 31,  109 => 27,  102 => 23,  92 => 16,  85 => 12,  75 => 7,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/calendar/show.html.twig", "/var/www/symfony/templates/admin/calendar/show.html.twig");
    }
}
