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

/* admin/admin_category_setting/index.html.twig */
class __TwigTemplate_436977e46ddcfe27c1e229343d774073 extends Template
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_category_setting/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "CategorySetting index";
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
        yield "    <h1>CategorySetting </h1>

       <div class=\"onlydesktop\">
     <table class=\"tableau\">
        <thead class=\"tableau\">
            <tr>
                <th class=\"colonnetableau\">Title</th>
                <th class=\"colonnetableau\">Prix</th>
                <th class=\"colonnetableau\">TextColor</th>
                <th class=\"colonnetableau\">BackGroundColor</th>
                <th class=\"colonnetableau\">action</th>
                <th class=\"colonnetableau\">action</th>
            </tr>
        </thead>
        <tbody>
        ";
        // line 21
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["category_settings"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["category_setting"]) {
            // line 22
            yield "            <tr>
              <td class=\"colonnetableaux\">";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "titleCategorySetting", [], "any", false, false, false, 23), "html", null, true);
            yield "</td>  
              <td class=\"colonnetableaux\">";
            // line 24
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "price", [], "any", false, false, false, 24)), "html", null, true);
            yield "</td>
              <td class=\"colonnetableaux\" style=\"background-color: ";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "textColor", [], "any", false, false, false, 25), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "textColor", [], "any", false, false, false, 25), "html", null, true);
            yield "</td>
              <td class=\"colonnetableaux\" style=\"background-color: ";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "backGroundColor", [], "any", false, false, false, 26), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "backGroundColor", [], "any", false, false, false, 26), "html", null, true);
            yield "</td>

              <td class=\"colonnetableaux\">
                    <a href=\"";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "id", [], "any", false, false, false, 29)]), "html", null, true);
            yield "\">show</a>
              </td>
              <td class=\"colonnetableaux\">
                    <a href=\"";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "id", [], "any", false, false, false, 32)]), "html", null, true);
            yield "\">modifier</a>
              </td>
            </tr>
        ";
            $context['_iterated'] = true;
        }
        // line 39
        if (!$context['_iterated']) {
            // line 36
            yield "            <tr>
                <td>Aucune correspondance trouvée</td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category_setting'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 40
        yield "        </tbody>
    </table>
</div>

   

<div class=\"onlymobil\">
        ";
        // line 47
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["category_settings"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["category_setting"]) {
            // line 48
            yield "               <p>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "titleCategorySetting", [], "any", false, false, false, 48), "html", null, true);
            yield " </p>
               <p>";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "textColor", [], "any", false, false, false, 49), "html", null, true);
            yield " </p>
               <p>";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "textColor", [], "any", false, false, false, 50), "html", null, true);
            yield " </p>
               <p>";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "backGroundColor", [], "any", false, false, false, 51), "html", null, true);
            yield " </p>
               
                <p>
                  <a href=\"";
            // line 54
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "id", [], "any", false, false, false, 54)]), "html", null, true);
            yield "\">show</a>

                </p>
                <p>
                    <a href=\"";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category_setting"], "id", [], "any", false, false, false, 58)]), "html", null, true);
            yield "\">modifier</a>

                </p>
       
      
            
             
               
              
           
        ";
            $context['_iterated'] = true;
        }
        // line 72
        if (!$context['_iterated']) {
            // line 69
            yield "           
                <p>Aucune Catégorie pour l'instant </p>
          
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category_setting'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 73
        yield "        
   
  </div>
       <a href=\"";
        // line 76
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_new");
        yield "\">Créer </a>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_category_setting/index.html.twig";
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
        return array (  213 => 76,  208 => 73,  199 => 69,  197 => 72,  182 => 58,  175 => 54,  169 => 51,  165 => 50,  161 => 49,  156 => 48,  151 => 47,  142 => 40,  133 => 36,  131 => 39,  123 => 32,  117 => 29,  109 => 26,  103 => 25,  99 => 24,  95 => 23,  92 => 22,  87 => 21,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_category_setting/index.html.twig", "/var/www/symfony/templates/admin/admin_category_setting/index.html.twig");
    }
}
