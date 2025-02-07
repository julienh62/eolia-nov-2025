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

/* cart/index.html.twig */
class __TwigTemplate_b7c39709708943c5e26d5b97600cfd3e extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "cart/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "panier";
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
        yield "
    <h1>Mon panier</h1>
 ";
        // line 8
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["items"] ?? null)) > 0)) {
            // line 9
            yield "  


<div class=\"onlydesktop\">
    <table class=\"tableau\">
        <thead class=\"tableau\">
            <tr>
                <th>Titre</th> 
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Prix</th>
                <th>Unité</th>
                <th>Stock</th>
                <th>Total</th>
                <th> Ajouter </th>
                <th> Enlever </th>
                <th>Supprimer</th>
            </tr>
        </thead>
        <tbody>
        ";
            // line 29
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 30
                yield "         
            <tr>
                <td class=\"tableaucart\">";
                // line 32
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 32), "title", [], "any", false, false, false, 32), "html", null, true);
                yield "</td>
            
                <td class=\"tableaucart\">";
                // line 34
                yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 34), "start", [], "any", false, false, false, 34)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 34), "start", [], "any", false, false, false, 34), "Y-m-d H:i:s"), "html", null, true)) : (""));
                yield "</td>
           
                <td class=\"tableaucart\">";
                // line 36
                yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 36), "end", [], "any", false, false, false, 36)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 36), "end", [], "any", false, false, false, 36), "Y-m-d H:i:s"), "html", null, true)) : (""));
                yield "</td>
           
                <td class=\"tableaucart\">";
                // line 38
                yield (( !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 38), "modifiedPrice", [], "any", false, false, false, 38))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 38), "modifiedPrice", [], "any", false, false, false, 38)), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 38), "category", [], "any", false, false, false, 38), "categorySetting", [], "any", false, false, false, 38), "price", [], "any", false, false, false, 38)), "html", null, true)));
                yield "</td>

                <td class=\"tableaucart\">";
                // line 40
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 40), "html", null, true);
                yield "</td>

              <td class=\"tableaucart\">";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "stock", [], "any", false, false, false, 42), "html", null, true);
                yield "</td>
           
                <td class=\"tableaucart\">";
                // line 44
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "total", [], "any", false, false, false, 44)), "html", null, true);
                yield "</td>

                   <td>
                        <a href=\"";
                // line 47
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_add", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 47), "id", [], "any", false, false, false, 47)]), "html", null, true);
                yield "\" class=\"success\">
                            🛒+
                        </a>
                    </td>
                          <td>
                        <a href=\" ";
                // line 52
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_decrement", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 52), "id", [], "any", false, false, false, 52)]), "html", null, true);
                yield "\" class=\"warning\">
                          🛒-
                        </a>
                    </td>
                       <td>
                       
                        <a href=\"";
                // line 58
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 58), "id", [], "any", false, false, false, 58)]), "html", null, true);
                yield "\" class=\"danger\">
                            <i class=\"fas fa-trash-alt\">Supprimer</i>
                        </a>
                    </td>
            </tr>
            
          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 65
            yield "      
        </tbody>


           <tfoot>
            <tr>
                <td>Total </td>
                <td class=\"text-start\">";
            // line 72
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["total"] ?? null)), "html", null, true);
            yield " </td>
                <td>
                    <a href=\"";
            // line 74
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_delete_all");
            yield "\" class=\"danger\">
                           Vider le panier
                    </a>
                   
                </td>
            </tr>
        </tfoot>
    </table>
</div>
<div class=\"onlymobil\">
  ";
            // line 84
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 85
                yield "       
                <h3>Titre</h3>
                <p>";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 87), "title", [], "any", false, false, false, 87), "html", null, true);
                yield "</p>
           
                <h3>Date de début</h3>
                <p>";
                // line 90
                yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 90), "start", [], "any", false, false, false, 90)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 90), "start", [], "any", false, false, false, 90), "Y-m-d H:i:s"), "html", null, true)) : (""));
                yield "</p>
           
                <h3>Date de fin</h3>
                <p>";
                // line 93
                yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 93), "end", [], "any", false, false, false, 93)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 93), "end", [], "any", false, false, false, 93), "Y-m-d H:i:s"), "html", null, true)) : (""));
                yield "</p>
        
                <h3>Prix</h3>
                <p class=\"tableau\">";
                // line 96
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 96), "price", [], "any", false, false, false, 96)), "html", null, true);
                yield "</p>
          
                  <h3>Unité</h3>
                <p class=\"tableau\">";
                // line 99
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 99), "html", null, true);
                yield "</p>
         
                <h3>Total</h3>
                <p class=\"tableau\">";
                // line 102
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "total", [], "any", false, false, false, 102)), "html", null, true);
                yield "</p>
          
                <h3>Ajouter</h3>
                   <p> <a href=\"";
                // line 105
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_add", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 105), "id", [], "any", false, false, false, 105)]), "html", null, true);
                yield "\" class=\"success\">
                            🛒 + 1
                        </a>
                        </p>
        
                <h3>Soustraire</h3>
                   <p>  <a href=\" ";
                // line 111
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_decrement", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 111), "id", [], "any", false, false, false, 111)]), "html", null, true);
                yield "\" class=\"warning\">
                          🛒 - 1
                        </a>
                        </p>
         
                <h3>Supprimer</h3>
                   <p>  <a href=\"";
                // line 117
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 117), "id", [], "any", false, false, false, 117)]), "html", null, true);
                yield "\" class=\"danger\">
                            <i class=\"fas fa-trash-alt\">Supprimer</i>
                        </a>
                        </p>
          
                <p>
                    <a class=\"milieu\" href=\"";
                // line 123
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_delete_all");
                yield "\" class=\"danger\">
                           Vider le panier
                    </a>
                </p>

        <p class=\"milieu\">
                Total ";
                // line 129
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["total"] ?? null)), "html", null, true);
                yield " 
            </p>

   ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 133
            yield "

</div>
<div class=\"milieu\">
    <a class=\"success\" href=\"";
            // line 137
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_agenda");
            yield "\">
           Compléter votre panier
       </a>
 </div>      
      
       <hr>
      ";
            // line 143
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 143)) {
                // line 144
                yield "          ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["cartService"] ?? null), "validateOrder", [], "method", false, false, false, 144)) {
                    // line 145
                    yield "                <form method=\"post\" action=\"";
                    yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_confirm");
                    yield "\">
                    ";
                    // line 146
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
                    foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                        // line 147
                        yield "                        <input type=\"hidden\" name=\"items[";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 147), "id", [], "any", false, false, false, 147), "html", null, true);
                        yield "][quantity]\" value=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 147), "html", null, true);
                        yield "\">
                        <input type=\"hidden\" name=\"items[";
                        // line 148
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 148), "id", [], "any", false, false, false, 148), "html", null, true);
                        yield "][activity]\" value=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activity", [], "any", false, false, false, 148), "title", [], "any", false, false, false, 148), "html", null, true);
                        yield "\">
                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 150
                    yield "                    <button type=\"submit\" class=\"success\">Valider la commande</button>
                </form>
            ";
                } else {
                    // line 152
                    yield " 
                 <h2> \"Stock insuffisant\"</h2>
            ";
                }
                // line 154
                yield " 
        ";
            } else {
                // line 156
                yield "            <div class=\"d-flex align-items-center\">
                <h2>Pour valider votre panier, vous devez vous inscrire </h2>
                <a href=\"";
                // line 158
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_registration");
                yield "\" class=\"secondary\">Créer un compte</a>
            </div>
            <div class=\"d-flex align-items-center\">
                <h2>Si vous avez déja un compte, vous devez vous connecter pour valider votre panier</h2>
                <a href=\"";
                // line 162
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
                yield "\" class=\"success\">Connexion</a>
            </div>
        ";
            }
            // line 165
            yield "
    ";
        } else {
            // line 167
            yield "        <p>Aucune séance dans le panier </p> 
        <p> Si un lien de paiement vous a été envoyé , il vous faut tout d'abord vous connecter via l'email de confirmation de création de votre compte </p>
        
        <a class=\"btn btn-primary\" href=\"";
            // line 170
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_agenda");
            yield "\">
            Retour aux séances
        </a>
    ";
        }
        // line 174
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "cart/index.html.twig";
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
        return array (  382 => 174,  375 => 170,  370 => 167,  366 => 165,  360 => 162,  353 => 158,  349 => 156,  345 => 154,  340 => 152,  335 => 150,  325 => 148,  318 => 147,  314 => 146,  309 => 145,  306 => 144,  304 => 143,  295 => 137,  289 => 133,  279 => 129,  270 => 123,  261 => 117,  252 => 111,  243 => 105,  237 => 102,  231 => 99,  225 => 96,  219 => 93,  213 => 90,  207 => 87,  203 => 85,  199 => 84,  186 => 74,  181 => 72,  172 => 65,  159 => 58,  150 => 52,  142 => 47,  136 => 44,  131 => 42,  126 => 40,  121 => 38,  116 => 36,  111 => 34,  106 => 32,  102 => 30,  98 => 29,  76 => 9,  74 => 8,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "cart/index.html.twig", "/var/www/symfony/templates/cart/index.html.twig");
    }
}
