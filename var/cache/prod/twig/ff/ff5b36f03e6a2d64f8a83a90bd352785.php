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

/* admin/admin_calendar/show_user.html.twig */
class __TwigTemplate_0dc39dcf70533ecf88fbd09163572de4 extends Template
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
        // line 1
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_calendar/show_user.html.twig", 1);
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
        yield "
";
        // line 7
        if (($context["Activity"] ?? null)) {
            // line 8
            yield "


    <h1> Détail de la séances ";
            // line 11
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 11), "html", null, true);
            yield " </h1>
    <h2> ";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["formattedStartDate"] ?? null), "html", null, true);
            yield "</h2>
    <h3>";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "stock", [], "any", false, false, false, 13), "html", null, true);
            yield "/";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "stock", [], "any", false, false, false, 13) + ($context["sommequantitecommande"] ?? null)), "html", null, true);
            yield "</h3>

    <div class =\"show-detail\">
        ";
            // line 16
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["picture"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 17
                yield "            ";
                // line 18
                yield "            ";
                if ( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["item"], "picture", [], "any", false, false, false, 18))) {
                    // line 19
                    yield "                <img class=\"imgsite\" src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "picture", [], "any", false, false, false, 19), "html", null, true);
                    yield "\" alt=\"Image de ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 19), "html", null, true);
                    yield "\">
            ";
                }
                // line 21
                yield "        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 22
            yield "    <h2> <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_list_user_purchase", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 22)]), "html", null, true);
            yield "\">Liste des utilisateurs à imprimer </a></h2>

    </div>

    </tr>
    <table class=\"table\">
        <tbody>


     


    
         ";
            // line 39
            yield "        

        <tr>
            <th>Nom du client</th>
            <th>Quantité commandée</th>
          <!--  <th>numero commande client</th>-->
            <th>Id client</th>
           <th>Action</th> 
           <th>Action</th> 
        </tr>
                ";
            // line 49
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["clientTotals"] ?? null));
            foreach ($context['_seq'] as $context["clientName"] => $context["totals"]) {
                // line 50
                yield "                    <tr>
                        <td>";
                // line 51
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["clientName"], "html", null, true);
                yield "</td>
                        <td>";
                // line 52
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["totals"], "totalQuantity", [], "any", false, false, false, 52), "html", null, true);
                yield "</td>
                     <!--   <td>";
                // line 53
                yield "</td> -->
                        <td>";
                // line 54
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["totals"], "userId", [], "any", false, false, false, 54), "html", null, true);
                yield "</td>

                <td>
                    <a href=\"";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_add_user", ["id" => ($context["id"] ?? null)]), "html", null, true);
                yield "\">Ajouter </a>
                </td>
                  ";
                // line 61
                yield "                      <td><a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("all_userid_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["totals"], "userId", [], "any", false, false, false, 61)]), "html", null, true);
                yield "\"> ouvrir les commandes du client </a></td>
                    </tr>


                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['clientName'], $context['totals'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 66
            yield "



<hr>
           <tr>
            <th>Total </th>
          <td>  ";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sommequantitecommande"] ?? null), "html", null, true);
            yield " </td>
          </tr>
  <tr>
            <th>Quantité-restante</th>
            <td>";
            // line 77
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "stock", [], "any", false, false, false, 77), "html", null, true);
            yield "</td>
        </tr>
       
        <tr>
            <th>Titre</th>
            <td>";
            // line 82
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 82), "html", null, true);
            yield "</td>
        </tr>

        <tr>
            <th>Date de début</th>
            <td>";
            // line 87
            yield ((($context["formattedStartDate"] ?? null)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(($context["formattedStartDate"] ?? null)), "html", null, true)) : (""));
            yield "</td>
        </tr>
        <tr>
            <th>Date de fin</th>
            <td>";
            // line 91
            yield ((($context["formattedEndDate"] ?? null)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(($context["formattedStartDate"] ?? null)), "html", null, true)) : (""));
            yield "</td>
        </tr>
        <tr>
            <th>Prix</th>
            <td>";
            // line 95
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["price"] ?? null)), "html", null, true);
            yield "</td>
        </tr>



        <tr>
            <th>Id activité</th>
            <td>";
            // line 102
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 102), "html", null, true);
            yield "</td>
        </tr>
   


        </tbody>
    </table>




    <div class=\"action\">
 

                <a href=\"";
            // line 116
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_add_user", ["id" => ($context["id"] ?? null)]), "html", null, true);
            yield "\">Ajouter un utilisateur</a>

              
    </div>

";
        }
        // line 122
        yield "


   <h1> Détail de la séances ";
        // line 125
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 125), "html", null, true);
        yield " </h1>
     <h2>Date: ";
        // line 126
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["formattedStartDate"] ?? null), "html", null, true);
        yield "</h2>
      <h2>Date: ";
        // line 127
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["formattedEndDate"] ?? null), "html", null, true);
        yield "</h2>
       ";
        // line 128
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "staffs", [], "any", false, false, false, 128));
        foreach ($context['_seq'] as $context["_key"] => $context["staff"]) {
            // line 129
            yield "        <h1> Staff:  ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "fullName", [], "any", false, false, false, 129), "html", null, true);
            yield " </h1>
      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['staff'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 131
        yield "    <div class=\"action\"> 
        <a href=\"";
        // line 132
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_agenda");
        yield "\">Retour au calendrier</a>

        <a href=\"";
        // line 134
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 134)]), "html", null, true);
        yield "\">modifier</a>
                ";
        // line 135
        yield Twig\Extension\CoreExtension::include($this->env, $context, "admin/calendar/_delete_form.html.twig");
        yield "  
    </div>

";
        yield from [];
    }

    // line 140
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 141
        yield "<script>
    // Sélectionnez tous les éléments avec l'attribut data-confirm
    const confirmButtons = document.querySelectorAll('[data-confirm]');

    // Attachez un gestionnaire d'événements clic à chaque bouton
    confirmButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const confirmationMessage = this.getAttribute('data-confirm');
            if (!window.confirm(confirmationMessage)) {
                e.preventDefault(); // Annule le clic si l'utilisateur n'a pas confirmé
            }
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
        return "admin/admin_calendar/show_user.html.twig";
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
        return array (  330 => 141,  323 => 140,  314 => 135,  310 => 134,  305 => 132,  302 => 131,  293 => 129,  289 => 128,  285 => 127,  281 => 126,  277 => 125,  272 => 122,  263 => 116,  246 => 102,  236 => 95,  229 => 91,  222 => 87,  214 => 82,  206 => 77,  199 => 73,  190 => 66,  178 => 61,  173 => 57,  167 => 54,  164 => 53,  160 => 52,  156 => 51,  153 => 50,  149 => 49,  137 => 39,  120 => 22,  114 => 21,  106 => 19,  103 => 18,  101 => 17,  97 => 16,  89 => 13,  85 => 12,  81 => 11,  76 => 8,  74 => 7,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_calendar/show_user.html.twig", "/var/www/symfony/templates/admin/admin_calendar/show_user.html.twig");
    }
}
