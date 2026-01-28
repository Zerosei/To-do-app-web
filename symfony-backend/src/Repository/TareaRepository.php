<?php

namespace App\Repository;

use App\Entity\Tarea;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tarea>
 */
class TareaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tarea::class);
    }

    //    /**
    //     * @return Tarea[] Returns an array of Tarea objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Tarea
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    /**
     * Devuelve todas las tareas de un usuario ordenadas de la más reciente a la más antigua.
    *
    * @return Tarea[]
    */
    public function findByUsuarioOrdenadas(int $usuarioId): array
    {
        $qb = $this->createQueryBuilder('t'); // creamos el QueryBuilder con alias t

        return $qb
            ->andWhere('t.usuario = :usuarioId')    // filtramos por el usuario indicado
            ->setParameter('usuarioId', $usuarioId) // enlazamos el valor del parámetro
            ->orderBy('t.fechaCreacion', 'DESC')    // ordenamos por fecha de creación descendente
            ->getQuery()
            ->getResult();
    }


    /**
     * Devuelve todas las tareas que cumplan con ciertos filtros
    *
    * @return Tarea[]
    */
    public function buscarPorFiltros(int $usuarioId, ?string $estado, ?string $texto): array
    {   
        $qb = $this->createQueryBuilder('t'); // creamos el QueryBuilder con alias t

        $qb
            ->andWhere('t.usuario = :usuarioId')    // filtramos por el usuario indicado
            ->setParameter('usuarioId', $usuarioId); // enlazamos el valor del parámetro

            if($estado !== null){
                $qb->andWhere('t.estado = :estado')
                ->setParameter('estado', $estado);
            }

            if($texto !== null){
                $normalizado = '%' . mb_strtolower($texto) .'%';
                $qb->andWhere('LOWER(t.titulo) LIKE :texto OR LOWER(t.descripcion) LIKE :texto')
                ->setParameter('texto', $normalizado);
            }

            $qb->orderBy('t.fechaCreacion', 'DESC');   // ordenamos por fecha de creación descendente
            return $qb->getQuery()
            ->getResult();
    }


    /**
    * Busca tareas por estado y devuelve el número de ellas
    * @return Tarea[]
    */
    public function contarTareasPorEstado(string $estado):array {
        return $qb = $this->createQueryBuilder('u')
        ->innerJoin('u.tareas', 't')
        ->select('t.estado AS estado, COUNT(t.id) AS total')
        ->groupBy('t.estado')
        ->getQuery()->getArrayResult();
    }
    

    /**
    * Busca tareas pendientes cuya fechaLimite esté dentro del intervalo indicado. 
    * @return Tarea[]
    */
    public function findPendientesPorVencer(int $usuarioId, \DateInterval $intervalo):array {
        $fechaHoy = new \DateTimeImmutable();
        $fechaMax = $fechaHoy->add($intervalo);
        
        return $qb = $this->createQueryBuilder('t')
        ->andWhere('t.usuario = :usuarioId AND t.fechaLimite BETWEEN :fechaHoy AND :fechaMax')
        ->andWhere('t.estado = :estado')
        ->andWhere('t.fechaLimite IS NOT NULL')
        ->setParameter('estado', 'pendiente')
        ->setParameter('usuarioId', $usuarioId)
        ->setParameter('fechaHoy', $fechaHoy)
        ->setParameter('fechaMax', $fechaMax)
        ->orderBy('t.fechaLimite','ASC')
        ->getQuery()->getResult();
        
    }
}
