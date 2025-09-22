/*
 =========================================
        CONCEITOS DO PROJETO
 =========================================

 a) Qual é a finalidade da BoletoInterface neste sistema? Por que é importante usá-la?
 
 A `BoletoInterface` define um contrato que obriga todas as classes de boleto a terem os mesmos
 comportamentos essenciais (gerar código de barras, validar, renderizar). Sua importância está
 em garantir o polimorfismo, permitindo que o sistema trate qualquer tipo de boleto da mesma
 forma, sem conhecer seus detalhes internos. Isso promove baixo acoplamento e flexibilidade.

 -----------------------------------------

 b) Explique por que a classe BoletoAbstrato precisa ser declarada como abstract. O que aconteceria
 se ela não fosse abstrata?

 Ela precisa ser `abstract` porque contém métodos abstratos (`renderizarHtml` e `renderizarPdf`),
 que são declarados mas não implementados. Uma classe abstrata não pode ser instanciada diretamente.
 Se ela não fosse abstrata, o PHP geraria um erro fatal, pois uma classe normal não pode ter
 métodos abstratos.

 -----------------------------------------

 c) O método renderizar() é implementado na classe abstrata, mas delega a execução para métodos
 abstratos. Qual é a vantagem dessa abordagem em termos de reuso e manutenção?

 Essa abordagem (padrão Template Method) centraliza a lógica comum (o `if` que escolhe o formato)
 em um só lugar, promovendo o reuso de código. A manutenção é simplificada, pois qualquer
 alteração na lógica de renderização é feita apenas na classe abstrata, e todas as classes
 filhas herdam a mudança automaticamente.

*/
